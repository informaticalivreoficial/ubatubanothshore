<?php

namespace Tests\Feature;

use App\Livewire\Web\ContactForm;
use App\Mail\Atendimento;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormMailTest extends TestCase
{
    public function test_contato_do_site_envia_email_para_o_endereco_de_contato(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('nome', 'Maria Silva')
            ->set('email', 'maria@example.com')
            ->set('mensagem', 'Gostaria de mais informações sobre o imóvel.')
            ->call('submit')
            ->assertSet('success', true);

        Mail::assertSent(Atendimento::class, function (Atendimento $mail) {
            return $mail->hasTo('fale@ubatubanorthshore.com.br')
                && $mail->hasReplyTo('maria@example.com');
        });
    }

    public function test_honeypot_nao_envia_email(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('nome', 'Spam')
            ->set('email', 'spam@example.com')
            ->set('mensagem', 'Conteúdo de spam com tamanho suficiente.')
            ->set('bairro', 'Centro')
            ->call('submit');

        Mail::assertNothingSent();
    }
}
