<?php

namespace Database\Seeders;

use App\Models\Appeal;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderStage;
use App\Models\OrderStatusHistory;
use App\Models\Proposal;
use App\Models\Review;
use App\Models\Service;
use App\Models\Subcategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MasterDomSeeder::class);

        // Удаляем старые демо-данные (каскады подчистят услуги, заказы, предложения и т.д.)
        User::where('login', 'like', 'demo_%')->delete();

        $categories = Category::with('subcategories')->get();
        if ($categories->isEmpty()) {
            $this->command->error('Нет категорий. Сначала запусти MasterDomSeeder.');
            return;
        }

        // ===== ЗАКАЗЧИКИ =====
        $customers = collect();
        $cities = ['Москва', 'Санкт-Петербург', 'Нижний Новгород'];
        foreach (range(1, 3) as $i) {
            $customers->push(User::create([
                'fio' => "Демо Заказчик $i",
                'name' => "Демо Заказчик $i",
                'login' => "demo_customer_$i",
                'phone' => '7900000000' . $i,
                'email' => "demo_customer_$i@masterdom.local",
                'password' => Hash::make('password'),
                'role' => 'customer',
                'moderation_status' => 'approved',
                'city' => $cities[$i - 1] ?? 'Москва',
            ]));
        }

        // ===== ИСПОЛНИТЕЛИ =====
        $execCities = ['Москва', 'Санкт-Петербург', 'Нижний Новгород', 'Казань', 'Екатеринбург', 'Новосибирск'];
        $executors = collect();

        foreach (range(1, 6) as $i) {
            $cat = $categories->random();
            $status = $i <= 4 ? 'approved' : ($i === 5 ? 'pending' : 'rejected');

            $executor = User::create([
                'fio' => "Демо Мастер $i",
                'name' => "Демо Мастер $i",
                'login' => "demo_executor_$i",
                'phone' => '7911000000' . $i,
                'email' => "demo_executor_$i@masterdom.local",
                'password' => Hash::make('password'),
                'role' => 'executor',
                'moderation_status' => $status,
                'moderation_comment' => $status === 'rejected' ? 'Не заполнено портфолио и описание.' : null,
                'organization_name' => "Мастерская №$i",
                'city' => $execCities[$i - 1] ?? 'Москва',
                'description' => "Опытный мастер с $i годами практики. Выполняю работы качественно и в срок. Работаю по договору, даю гарантию.",
                'primary_category_id' => $cat->id,
            ]);
            $executors->push($executor);

            // Услуги для approved и pending
            if ($status !== 'rejected') {
                $subcats = $cat->subcategories;
                if ($subcats->isEmpty()) {
                    $subcats = Subcategory::where('category_id', $cat->id)->get();
                }
                foreach ($subcats->take(3) as $sub) {
                    Service::create([
                        'executor_id' => $executor->id,
                        'category_id' => $cat->id,
                        'subcategory_id' => $sub->id,
                        'name' => $sub->name . ' под ключ',
                        'description' => 'Профессиональное выполнение работ: ' . $sub->name . '. Используем качественные материалы и современный инструмент.',
                        'min_price' => rand(500, 5000),
                        'unit' => ['м²', 'услуга', 'час', 'шт'][array_rand(['м²', 'услуга', 'час', 'шт'])],
                    ]);
                }
            }
        }

        $approvedExecutors = $executors->where('moderation_status', 'approved')->values();

        // ===== ХЕЛПЕРЫ =====
        $createOrder = function (User $customer, Category $category, Subcategory $subcategory, string $status, array $extra = []) {
            $order = Order::create(array_merge([
                'customer_id' => $customer->id,
                'category_id' => $category->id,
                'subcategory_id' => $subcategory->id,
                'title' => 'Заявка: ' . $subcategory->name,
                'description' => 'Необходимо выполнить работы: ' . $subcategory->name . '. Подробности по телефону. Требуется аккуратный подход и соблюдение сроков.',
                'city' => $customer->city,
                'address' => 'ул. Примерная, д. ' . rand(1, 100) . ', кв. ' . rand(1, 200),
                'start_date' => Carbon::now()->addDays(rand(1, 10)),
                'end_date' => Carbon::now()->addDays(rand(11, 30)),
                'budget_min' => rand(2000, 10000),
                'budget_max' => rand(11000, 50000),
                'status' => $status,
                'photos' => [],
            ], $extra));

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'open',
                'comment' => 'Заявка создана заказчиком',
            ]);

            return $order;
        };

        $makeProposal = function (Order $order, User $executor, string $status) {
            $price = rand($order->budget_min, $order->budget_max);
            return Proposal::create([
                'order_id' => $order->id,
                'executor_id' => $executor->id,
                'price' => $price,
                'deadline' => Carbon::now()->addDays(rand(5, 20))->format('d.m.Y'),
                'description' => 'Готов выполнить работы в указанные сроки. Опыт более 5 лет, работаю с материалами заказчика или своими.',
                'comment' => 'Стоимость может быть скорректирована после осмотра объекта.',
                'status' => $status,
            ]);
        };

        $makeStages = function (Order $order, Proposal $proposal, array $statuses = ['planned', 'in_progress']) {
            $count = count($statuses);
            $stagePrice = (int) floor($proposal->price / $count);
            $remaining = $proposal->price;

            foreach ($statuses as $idx => $st) {
                $price = ($idx === $count - 1) ? $remaining : $stagePrice;
                $remaining -= $price;

                OrderStage::create([
                    'order_id' => $order->id,
                    'name' => 'Этап ' . ($idx + 1),
                    'description' => 'Выполнение работ по этапу ' . ($idx + 1),
                    'planned_end' => Carbon::now()->addDays(rand(3, 15)),
                    'actual_end' => $st === 'done' ? Carbon::now()->subDays(rand(1, 3)) : null,
                    'price' => max(0, $price),
                    'status' => $st,
                    'photos' => [],
                ]);
            }
        };

        // ===== ОТКРЫТЫЕ ЗАЯВКИ (open) =====
        foreach (range(1, 6) as $i) {
            $cat = $categories->random();
            $sub = $cat->subcategories->isNotEmpty()
                ? $cat->subcategories->random()
                : Subcategory::where('category_id', $cat->id)->first();

            $order = $createOrder($customers->random(), $cat, $sub, 'open');
            // Некоторые открытые с 1 pending предложением
            if ($i <= 2) {
                $makeProposal($order, $approvedExecutors->random(), 'pending');
            }
        }

        // ===== ВЫБОР ИСПОЛНИТЕЛЯ (choosing) =====
        foreach (range(1, 2) as $i) {
            $cat = $categories->random();
            $sub = $cat->subcategories->isNotEmpty()
                ? $cat->subcategories->random()
                : Subcategory::where('category_id', $cat->id)->first();

            $order = $createOrder($customers->random(), $cat, $sub, 'choosing');
            $order->update(['status' => 'choosing']);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'choosing',
                'comment' => 'Поступили предложения от исполнителей',
            ]);

            $makeProposal($order, $approvedExecutors->random(), 'pending');
            $makeProposal($order, $approvedExecutors->random(), 'pending');
        }

        // ===== В РАБОТЕ (in_progress) =====
        foreach (range(1, 2) as $i) {
            $cat = $categories->random();
            $sub = $cat->subcategories->isNotEmpty()
                ? $cat->subcategories->random()
                : Subcategory::where('category_id', $cat->id)->first();

            $order = $createOrder($customers->random(), $cat, $sub, 'in_progress');

            $executor = $approvedExecutors->random();
            $accepted = $makeProposal($order, $executor, 'accepted');
            $makeProposal($order, $approvedExecutors->where('id', '!=', $executor->id)->first(), 'rejected');

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'in_progress',
                'comment' => "Принято предложение исполнителя #{$executor->id}",
            ]);

            $makeStages($order, $accepted, ['planned', 'in_progress']);
        }

        // ===== НА ПРОВЕРКЕ (on_review) =====
        $cat = $categories->random();
        $sub = $cat->subcategories->isNotEmpty()
            ? $cat->subcategories->random()
            : Subcategory::where('category_id', $cat->id)->first();

        $orderReview = $createOrder($customers->random(), $cat, $sub, 'on_review');
        $executorReview = $approvedExecutors->random();
        $acceptedReview = $makeProposal($orderReview, $executorReview, 'accepted');
        $makeProposal($orderReview, $approvedExecutors->where('id', '!=', $executorReview->id)->first(), 'rejected');

        OrderStatusHistory::create([
            'order_id' => $orderReview->id,
            'status' => 'in_progress',
            'comment' => 'Заказ взят в работу',
        ]);
        OrderStatusHistory::create([
            'order_id' => $orderReview->id,
            'status' => 'on_review',
            'comment' => 'Исполнитель отправил заказ на проверку',
        ]);

        $makeStages($orderReview, $acceptedReview, ['done', 'done']);

        // ===== ЗАВЕРШЁННЫЕ (completed) =====
        foreach (range(1, 3) as $i) {
            $cat = $categories->random();
            $sub = $cat->subcategories->isNotEmpty()
                ? $cat->subcategories->random()
                : Subcategory::where('category_id', $cat->id)->first();

            $customer = $customers->random();
            $order = $createOrder($customer, $cat, $sub, 'completed');
            $executor = $approvedExecutors->random();
            $accepted = $makeProposal($order, $executor, 'accepted');
            $makeProposal($order, $approvedExecutors->where('id', '!=', $executor->id)->first(), 'rejected');

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'in_progress',
                'comment' => 'Заказ взят в работу',
            ]);
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'on_review',
                'comment' => 'Исполнитель отправил заказ на проверку',
            ]);
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'completed',
                'comment' => 'Заказ подтверждён заказчиком',
            ]);

            $makeStages($order, $accepted, ['done', 'done']);

            Review::create([
                'order_id' => $order->id,
                'customer_id' => $customer->id,
                'executor_id' => $executor->id,
                'rating' => rand(4, 5),
                'comment' => 'Отличная работа! Всё сделано качественно и в срок. Рекомендую этого мастера.',
                'is_hidden' => false,
            ]);
        }

        // ===== ОТМЕНЁННАЯ (cancelled) =====
        $cat = $categories->random();
        $sub = $cat->subcategories->isNotEmpty()
            ? $cat->subcategories->random()
            : Subcategory::where('category_id', $cat->id)->first();
        $cancelledOrder = $createOrder($customers->random(), $cat, $sub, 'cancelled');
        OrderStatusHistory::create([
            'order_id' => $cancelledOrder->id,
            'status' => 'cancelled',
            'comment' => 'Заявка отменена заказчиком',
        ]);

        // ===== УВЕДОМЛЕНИЯ =====
        foreach ($customers as $c) {
            Notification::create([
                'user_id' => $c->id,
                'type' => 'welcome',
                'message' => 'Добро пожаловать в МастерДом! Создайте первую заявку и получите предложения от мастеров.',
                'is_read' => false,
            ]);
        }

        foreach ($approvedExecutors as $e) {
            Notification::create([
                'user_id' => $e->id,
                'type' => 'moderation_approved',
                'message' => 'Ваш профиль прошёл модерацию. Теперь вы можете отправлять предложения по заявкам.',
                'is_read' => false,
            ]);
        }

        $pending = $executors->where('moderation_status', 'pending')->first();
        if ($pending) {
            Notification::create([
                'user_id' => $pending->id,
                'type' => 'moderation_pending',
                'message' => 'Ваш профиль отправлен на модерацию. Ожидайте решения администратора.',
                'is_read' => false,
            ]);
        }

        // ===== ОБРАЩЕНИЯ =====
        Appeal::create([
            'user_id' => $customers->first()->id,
            'subject' => 'Вопрос по оплате',
            'message' => 'Подскажите, как происходит оплата через платформу? Нужно ли переводить предоплату?',
            'status' => 'open',
        ]);

        Appeal::create([
            'user_id' => $executors->first()->id,
            'subject' => 'Уточнение по модерации',
            'message' => 'Сколько времени занимает проверка профиля исполнителя?',
            'status' => 'in_progress',
        ]);

        $this->command->info('Демо-данные успешно добавлены.');
        $this->command->info('Заказчики: demo_customer_1..3 (пароль: password)');
        $this->command->info('Исполнители: demo_executor_1..4 (approved), 5 (pending), 6 (rejected) (пароль: password)');
    }
}
