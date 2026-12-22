<?php

return [
    'required' => 'Поле «:attribute» обязательно для заполнения.',
    'string' => 'Поле «:attribute» должно быть строкой.',
    'email' => 'Поле «:attribute» должно быть корректным email-адресом.',
    'unique' => 'Такое значение поля «:attribute» уже используется.',
    'confirmed' => 'Поле «:attribute» не совпадает с подтверждением.',
    'accepted' => 'Необходимо принять «:attribute».',
    'numeric' => 'Поле «:attribute» должно быть числом.',
    'integer' => 'Поле «:attribute» должно быть целым числом.',
    'date' => 'Поле «:attribute» должно быть корректной датой.',
    'after_or_equal' => 'Поле «:attribute» должно быть равно или позже :date.',
    'exists' => 'Выбранное значение поля «:attribute» не найдено.',
    'image' => 'Файл «:attribute» должен быть изображением.',
    'mimes' => 'Файл «:attribute» должен быть одного из форматов: :values.',
    'in' => 'Выбранное значение поля «:attribute» недопустимо.',
    'max' => [
        'string' => 'Поле «:attribute» не может быть длиннее :max символов.',
        'numeric' => 'Поле «:attribute» не может быть больше :max.',
        'file' => 'Файл «:attribute» не может быть больше :max КБ.',
    ],
    'min' => [
        'string' => 'Поле «:attribute» должно быть не менее :min символов.',
        'numeric' => 'Поле «:attribute» должно быть не меньше :min.',
    ],
    'attributes' => [
        'fio' => 'ФИО',
        'login' => 'Логин',
        'phone' => 'Телефон',
        'email' => 'Email',
        'password' => 'Пароль',
        'role' => 'Тип аккаунта',
        'rules' => 'согласие с правилами',
        'city' => 'Город',
        'organization_name' => 'Название организации',
        'primary_category_id' => 'Основная категория',
    ],
];
