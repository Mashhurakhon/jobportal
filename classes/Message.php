<?php
// Сообщение со страницы "Контакты"
class Message extends Model
{
    protected const TABLE = 'messages';
    protected const FIELDS = ['name', 'email', 'message'];

    protected function validate(): void
    {
        $form = new Validator();
        $form->length($this->name, 100, 'Укажите имя.');
        $form->email($this->email);
        $form->length($this->message, 3000, 'Напишите сообщение (до 3000 символов).');
        $form->finish();
    }
}
