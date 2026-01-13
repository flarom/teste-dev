<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GlFibra | Contato</title>
    <link href="{{ asset('css/contact.css') }}" rel="stylesheet">
</head>
<body>
    <header class="site-header">
        <div class="header-left">
            <a href="https://glfibra.com.br">
                <img id="logo" src="{{ asset('images/logo.svg') }}" data-logo-desktop="{{ asset('images/logo.svg') }}"
                    data-logo-mobile="{{ asset('images/logo_small.svg') }}" alt="Logo Gl Fibra" loading="lazy" >
            </a>
        </div>

        <button class="menu-toggle" aria-label="{{ s('contact.header.open-menu') }}">
            <span class="material-symbols-rounded">menu</span>
        </button>

        <nav class="header-menu">
            <div class="menu-item has-submenu">
                <span class="title">{{ s('contact.header.for-you') }}</span>
                <ul class="items">
                    <li><a href="https://glfibra.com.br/produtos/internet/1">{{ s('contact.header.for-you.internet') }}</a></li>
                    <li><a href="https://glfibra.com.br/produtos/telefone-movel/2">{{ s('contact.header.for-you.mobile') }}</a></li>
                    <li><a href="https://glfibra.com.br/produtos/telefone-fixo/3">{{ s('contact.header.for-you.phone') }}</a></li>
                    <li><a href="https://glfibra.com.br/produtos/gl-home/4">{{ s('contact.header.for-you.glhome') }}</a></li>
                </ul>
            </div>

            <a href="https://glfibra.com.br/para-empresas">{{ s('contact.header.for-enterprise') }}</a>
            <a href="https://glfibra.com.br/para-gamers">{{ s('contact.header.for-gamers') }}</a>
            <a href="https://portal.glfibra.com.br/login" target="_blank">{{ s('contact.header.client-zone') }}</a>
        </nav>
    </header>

    <section>
        <div class="banner-container">
            <div class="banner-image">
                <img src="https://glfibra.com.br/uploads/d645920e395fedad7bbbed0eca3fe2e0/a87ff679a2f3e71d9181a67b7542122c/640f37fad097ff21624ac838afe086bc.webp" alt="Banner Contato">
                <div class="banner-text">
                    <h2>{{ s('contact.banner.subtitle') }}</h2>
                    <h1>{{ s('contact.banner.title') }}</h1>
                </div>
            </div>
        </div>
    </section>
    
    <div class="page-container">
        <section class="form-container">
            <h1>{{ s('contact.form.title') }}</h1>
            <p>{{ s('contact.form.subtitle') }}</p>
            <form method="POST" action="{{ route('contact.store') }}">
                @csrf
                <div class="field-group">
                    <div class="field-row">
                        <div class="field">
                            <label>{{ s('contact.form.field.name') }}<abbr title="{{ s('contact.form.required') }}">*</abbr></label>
                            <input type="text" name="name" required>
                        </div>
                        
                        <div class="field">
                            <label>{{ s('contact.form.field.email') }}<abbr title="{{ s('contact.form.required') }}">*</abbr></label>
                            <input type="email" name="email" required>
                        </div>
                    </div>
                    
                    <div class="field-row">
                        <div class="field">
                            <label>{{ s('contact.form.field.phone') }}</label>
                            <input type="text" name="phone">
                        </div>
                        
                        <div class="field">
                            <label>{{ s('contact.form.field.wpp') }}</label>
                            <input type="text" name="whatsapp">
                        </div>
                    </div>
                </div>
                
                <div class="field-group">
                    <div class="big-field">
                        <label>{{ s('contact.form.field.message') }}<abbr title="{{ s('contact.form.required') }}">*</abbr></label>
                        <textarea name="message" rows="5" required></textarea>
                    </div>
                    <div class="field">
                        <button type="submit" class="primary">{{ s('contact.form.send') }}</button>
                    </div>
                </div>
                
                <div class="field-group">
                    <div>
                        <p>{{ s('contact.form.notice.before') }}
                            <a href="https://glfibra.com.br/politicas-de-privacidade" target="_blank">{{ s('contact.form.notice.first-url') }}</a>
                            {{ s('contact.form.notice.middle') }}
                            <a href="https://glfibra.com.br/termos-de-uso" target="_blank">{{ s('contact.form.notice.second-url') }}</a>
                            {{ s('contact.form.notice.after') }}
                        </p>
                    </div>
                </div>
            </form>
        </section>
        <section class="form-container">
            <div class="other-contact">
                <div class="other-contact-text">
                    <h2>{{ s('contact.other.title') }}</h2>
                    <p>{{ s('contact.other.subtitle') }}</p>
                </div>
                <div class="other-contact-contacts">
                    <ul>
                        <li>
                            <h3>{{ s('contact.other.24h-support') }}</h3>
                            <a href="mailto:suporte@glfibra.com.br">suporte@glfibra.com.br</a>
                            <a href="tel:555435150000">54 3515-0000</a>
                            <a href="https://api.whatsapp.com/send/?phone=5435150000" target="_blank">WhatsApp</a>
                        </li>
                        <li>
                            <h3>{{ s('contact.other.enterprise-chanel') }}</h3>
                            <a href="mailto:suporte@glfibra.com.br">suporte@glfibra.com.br</a>
                            <a href="tel:555435150000">54 3515-0000</a>
                            <a href="https://api.whatsapp.com/send/?phone=5435150000" target="_blank">WhatsApp</a>
                        </li>
                        <li>
                            <h3>{{ s('contact.other.financial') }}</h3>
                            <a href="mailto:suporte@glfibra.com.br">suporte@glfibra.com.br</a>
                            <a href="tel:555435150000">54 3515-0000</a>
                            <a href="https://api.whatsapp.com/send/?phone=5435150000" target="_blank">WhatsApp</a>
                        </li>
                        <li>
                            <h3>{{ s('contact.other.customer-service') }}</h3>
                            <a href="mailto:suporte@glfibra.com.br">suporte@glfibra.com.br</a>
                            <a href="tel:555435150000">54 3515-0000</a>
                            <a href="https://api.whatsapp.com/send/?phone=5435150000" target="_blank">WhatsApp</a>
                        </li>
                        <li>
                            <h3>{{ s('contact.other.commercial-sales') }}</h3>
                            <a href="mailto:suporte@glfibra.com.br">suporte@glfibra.com.br</a>
                            <a href="tel:555435150000">54 3515-0000</a>
                            <a href="https://api.whatsapp.com/send/?phone=5435150000" target="_blank">WhatsApp</a>
                        </li>
                        <li>
                            <h3>{{ s('contact.other.service') }}</h3>
                            <a href="mailto:suporte@glfibra.com.br">suporte@glfibra.com.br</a>
                            <a href="tel:555435150000">54 3515-0000</a>
                            <a href="https://api.whatsapp.com/send/?phone=5435150000" target="_blank">WhatsApp</a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    </div>

    <section>
        @include('partials.map')
    </section>

    <footer>
        <div class="footer-row">
            <div class="logo-container">
                <img id="logo" src="{{ asset('images/logo.svg') }}" data-logo-desktop="{{ asset('images/logo.svg') }}"    
                data-logo-mobile="{{ asset('images/logo_small.svg') }}" alt="Logo Gl Fibra" loading="lazy">
            </div>
            <div>
                <p>{{ s('footer.address.1') }}</p>
                <p>{{ s('footer.address.2') }}</p>
            </div>
            <div>
                <p><strong>{{ s('contact.other.service') }}</strong></p>
                <p><a href="tel:555435150000">55 54 3515-0000</a></p>
            </div>
        </div>
    </footer>

    <script>
        // menuno mobile
        const toggle = document.querySelector('.menu-toggle');
        const menu = document.querySelector('.header-menu');
        const logo = document.getElementById('logo');

        toggle.addEventListener('click', () => {
            menu.classList.toggle('open');
        });

        document.querySelectorAll('.has-submenu > .title').forEach(title => {
            title.addEventListener('click', () => {
                title.parentElement.classList.toggle('open');
            });
        });

        function updateLogo() {
            if (window.innerWidth <= 900) {
                logo.src = logo.dataset.logoMobile;
            } else {
                logo.src = logo.dataset.logoDesktop;
            }
        }

        window.addEventListener('resize', updateLogo);
        updateLogo();

        // detectar scroll e mudar a forma em que o header é exibido
        const header = document.querySelector('header.site-header');

        function onScroll() {
            if (window.scrollY > 10) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }
        }

        window.addEventListener('scroll', onScroll);
        onScroll();
    </script>
</body>
</html>
