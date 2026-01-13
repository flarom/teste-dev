# contato - gl fibra

tela de contato para teste de desenvolvedor.

## requisitos para serem cumpridos

- [x] Projeto desenvolvido em Laravel
- [ ] Projeto com Banco de dados Mysql  
    > fiz usando SQLite
- [x] Projeto deve ser idêntico ao layout  
    > acredito que o layout ta semelhante o suficiente, mas fiz usando HTML e CSS puros, e com a aparência que eu achei melhor, na minha opinião.
- [x] Criar página de contato responsiva (deve funcionar entre 460px de largura até 1920px)
- [x] Todos os títulos, textos de informação devem ser cadastrados no banco de dados para ser exibido na tela (Não precisa ter administração apenas uma tabela com os registros)  
    > - [migração](database/migrations/2026_01_13_125550_create_strings_table.php)
    > - [modelo](app/Models/SiteString.php)
    > - [seeder](database/seeders/StringsSeeder.php)
- [x] Criar mapa usando https://www.openstreetmap.org/copyright
    > - [view](resources/views/partials/map.blade.php)
- [x] adicionar ao menos 5 pontos no mapa
- [x] Pegar pontos de localização do mapa do banco de dados.
    > - [migração](database/migrations/2026_01_12_175525_create_branches_table.php)
    > - [modelo](app/Models/Branch.php)
    > - [seeder](database/seeders/BranchesSeeder.php)
- [ ] Enviar dados do formulário de contato via e-mail
    > não tenho certeza se está funcionando, emails estão sendo enviados para `storage/logs/laravel.log`.
    > - [mensagem](app/Mail/ContactMessageMail.php)
    > - [view](resources/views/emails/contact.blade.php)
- [x] Salvar o formulário dados do formulário de contato no banco de dados
    > - [migração](database/migrations/2026_01_12_124314_create_contacts_table.php)
    > - [segunda migração patch](database/migrations/2026_01_12_130150_add_message_to_contacts_table.php)
    > - [modelo](app/Models/Contact.php)

### Em resumo
usei SQLite no lugar de MySql, não consegui fazer o email funcionar direito

## rodar
```sh
# usa php 8.4.0, laravel 12.46.0, e composer 2.9.3
git clone https://github.com/flarom/teste-dev
cd teste-dev
composer run dev
php artisan migrate:fresh --seed
```

Projeto vai estar disponivel em http://localhost:8000/contato