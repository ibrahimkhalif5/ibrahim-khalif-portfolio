<section id="contact" class="contact">
    <div class="wrap">
        <h2>{{ config('portfolio.contact.headline') }}</h2>
        <p>{{ config('portfolio.contact.description') }}</p>
        <div class="actions">
            <a href="{{ config('portfolio.social.email') }}" class="button button-primary">Email me</a>
            <a href="{{ config('portfolio.social.linkedin') }}" target="_blank" rel="noopener noreferrer" class="button">LinkedIn</a>
            <a href="{{ config('portfolio.social.github') }}" target="_blank" rel="noopener noreferrer" class="button">GitHub</a>
        </div>
        <p class="contact-email">{{ config('portfolio.personal.email') }}</p>
    </div>
</section>
