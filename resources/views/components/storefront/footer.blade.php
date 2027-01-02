@props(['logo', 'direction'])

<footer class="site-footer on-deep">
    <div class="wrap grid gap-14">
        <div class="site-footer__grid">
            <div class="site-footer__brand grid content-start gap-5">
                <x-ui.logo :concept="$logo" tone="dark"/>
                <p class="max-w-xs text-small">Gifts chosen with care, wrapped by hand and sent with your words inside.</p>
            </div>
            <div>
                <h2 class="mb-3 text-lede">Gifts</h2>
                <ul class="text-small">
                    <li><a href="#birthday">Birthday hampers</a></li>
                    <li><a href="#anniversary">Anniversary hampers</a></li>
                    <li><a href="#wedding">Wedding hampers</a></li>
                    <li><a href="#baby">Baby hampers</a></li>
                    <li><a href="#festival">Festive collections</a></li>
                </ul>
            </div>
            <div>
                <h2 class="mb-3 text-lede">Visit</h2>
                <ul class="text-small">
                    <li>Contact details will be published before orders open.</li>
                    <li>Social media links are placeholders and are not connected yet.</li>
                    <li><a href="#enquiry">Custom hamper enquiry</a></li>
                    <li><a href="#story">Our story</a></li>
                </ul>
            </div>
            <div>
                <h2 class="mb-3 text-lede">Placeholders</h2>
                <ul class="text-small">
                    <li>Instagram: link to be added</li>
                    <li>Facebook: link to be added</li>
                    <li>Pinterest: link to be added</li>
                </ul>
            </div>
        </div>
        <x-ui.divider :direction="$direction"/>
        <p class="text-center text-label">© {{ date('Y') }} Thulika Hampers. Development homepage. Sample products and prices.</p>
    </div>
</footer>
