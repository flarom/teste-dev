<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SiteString;

class StringsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SiteString::insert([
            [ 'key' => 'contact.header.open-menu', 'value' => 'Abrir menu', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.header.for-you', 'value' => 'Para você', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.header.for-you.internet', 'value' => 'Internet', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.header.for-you.mobile', 'value' => 'Telefone Móvel', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.header.for-you.phone', 'value' => 'Telefone Fixo', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.header.for-you.glhome', 'value' => 'GLHome', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.header.for-enterprise', 'value' => 'Para empresas', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.header.for-gamers', 'value' => 'Para gamers', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.header.client-zone', 'value' => 'Área do cliente', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.banner.title', 'value' => 'Fale conosco', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.banner.subtitle', 'value' => 'GL FIBRA CONTATO', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.title', 'value' => 'Formulário', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.subtitle', 'value' => 'Mudamos e, mudar é evoluir.', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.field.name', 'value' => 'Nome', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.field.email', 'value' => 'Email', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.field.phone', 'value' => 'Telefone', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.field.wpp', 'value' => 'WhatsApp', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.field.message', 'value' => 'Mensagem', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.required', 'value' => 'Requerido', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.send', 'value' => 'Enviar mensagem', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.notice.before', 'value' => 'Ao enviar esse formulário você aceita todos os termos contidos em nossa', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.notice.first-url', 'value' => 'política de privacidade', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.notice.middle', 'value' => 'e', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.notice.second-url', 'value' => 'termos de uso', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.form.notice.after', 'value' => '.', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.other.title', 'value' => 'Outras formas de contato', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.other.subtitle', 'value' => 'Se preferir pode usar um desses meios alternativos para entrar em contato. Vamos auxiliar o mais breve possível!', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.other.24h-support', 'value' => 'Suporte 24h', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.other.enterprise-chanel', 'value' => 'Canal empresas', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.other.financial', 'value' => 'Financeiro', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.other.customer-service', 'value' => 'SAC', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.other.commercial-sales', 'value' => 'Comercial/Vendas', 'locale' => 'pt_BR' ],
            [ 'key' => 'contact.other.service', 'value' => 'Atendimento', 'locale' => 'pt_BR' ],
            [ 'key' => 'footer.address.1', 'value' => 'Av. José Oscar Salazar, 544, Sala 2 Bairro Três Vendas - Erechim / RS', 'locale' => 'pt_BR' ],
            [ 'key' => 'footer.address.2', 'value' => 'Rua Jacob Gremmelmaier, 1166, sala 02, Bairro Centro - Getúlio Vargas', 'locale' => 'pt_BR' ],
        ]);
    }
}
