@extends('layouts.website')

@section('content')
    @include('partials.navigation')

    <div class="container text-center mt-5">
        <h3>Terms & Conditions</h3>
        <p class="lead">Last updated: June 30, 2023</p>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="terms-card">
            <h4 class="">Terms of Service</h4>
            <p>Welcome to Your Company. By accessing and using this website, you accept and agree to be bound by the terms
                and provisions of this agreement. These Terms of Service apply to all users of the site, including without
                limitation users who are browsers, vendors, customers, merchants, and/ or contributors of content.</p>

            <h4><i class="fas fa-file-signature text-primary mr-2"></i> Intellectual Property Rights</h4>
            <p>Unless otherwise stated, we or our licensors own the intellectual property rights in the website and material
                on the website. Subject to the license below, all these intellectual property rights are reserved.</p>
            <p>You may view, download for caching purposes only, and print pages from the website for your own personal use,
                subject to the restrictions set out below and elsewhere in these terms and conditions.</p>
            <p>You must not:</p>
            <ul>
                <li>Republish material from this website (including republication on another website)</li>
                <li>Sell, rent or sub-license material from the website</li>
                <li>Show any material from the website in public</li>
                <li>Reproduce, duplicate, copy or otherwise exploit material on our website for a commercial purpose</li>
                <li>Edit or otherwise modify any material on the website</li>
                <li>Redistribute material from this website except for content specifically and expressly made available for
                    redistribution</li>
            </ul>

            <h4><i class="fas fa-exclamation-triangle text-primary mr-2"></i> Acceptable Use</h4>
            <p>You must not use this website in any way that causes, or may cause, damage to the website or impairment of
                the availability or accessibility of the website; or in any way which is unlawful, illegal, fraudulent or
                harmful, or in connection with any unlawful, illegal, fraudulent or harmful purpose or activity.</p>
            <p>You must not use this website to copy, store, host, transmit, send, use, publish or distribute any material
                which consists of (or is linked to) any spyware, computer virus, Trojan horse, worm, keystroke logger,
                rootkit or other malicious computer software.</p>
            <p>You must not conduct any systematic or automated data collection activities (including without limitation
                scraping, data mining, data extraction and data harvesting) on or in relation to this website without our
                express written consent.</p>

            <h4><i class="fas fa-shopping-cart text-primary mr-2"></i> Purchases and Payment</h4>
            <p>If you wish to purchase any product or service made available through our website, you may be asked to supply
                certain information relevant to your purchase including, without limitation, your credit card number, the
                expiration date of your credit card, your billing address, and your shipping information.</p>
            <p>You represent and warrant that: (i) you have the legal right to use any credit card(s) or other payment
                method(s) in connection with any purchase; and that (ii) the information you supply to us is true, correct
                and complete.</p>
            <p>We reserve the right to refuse or cancel your order at any time for certain reasons including but not limited
                to: product or service availability, errors in the description or price of the product or service, error in
                your order or other reasons.</p>
            <p>We reserve the right to refuse or cancel your order if fraud or an unauthorized or illegal transaction is
                suspected.</p>

            <h4><i class="fas fa-ban text-primary mr-2"></i> Prohibited Activities</h4>
            <p>In addition to other prohibitions as set forth in the Terms of Service, you are prohibited from using the
                site or its content:</p>
            <ul>
                <li>For any unlawful purpose</li>
                <li>To solicit others to perform or participate in any unlawful acts</li>
                <li>To violate any international, federal, provincial or state regulations, rules, laws, or local ordinances
                </li>
                <li>To infringe upon or violate our intellectual property rights or the intellectual property rights of
                    others</li>
                <li>To harass, abuse, insult, harm, defame, slander, disparage, intimidate, or discriminate based on gender,
                    sexual orientation, religion, ethnicity, race, age, national origin, or disability</li>
                <li>To submit false or misleading information</li>
                <li>To upload or transmit viruses or any other type of malicious code that will or may be used in any way
                    that will affect the functionality or operation of the Service or of any related website, other
                    websites, or the Internet</li>
                <li>To collect or track the personal information of others</li>
                <li>To spam, phish, pharm, pretext, spider, crawl, or scrape</li>
                <li>For any obscene or immoral purpose</li>
                <li>To interfere with or circumvent the security features of the Service or any related website, other
                    websites, or the Internet</li>
            </ul>

            <h4><i class="fas fa-gavel text-primary mr-2"></i> Limitation of Liability</h4>
            <p>In no event shall Your Company, nor its directors, employees, partners, agents, suppliers, or affiliates, be
                liable for any indirect, incidental, special, consequential or punitive damages, including without
                limitation, loss of profits, data, use, goodwill, or other intangible losses, resulting from:</p>
            <ul>
                <li>Your access to or use of or inability to access or use the Service</li>
                <li>Any conduct or content of any third party on the Service</li>
                <li>Any content obtained from the Service</li>
                <li>Unauthorized access, use or alteration of your transmissions or content</li>
            </ul>
            <p>This limitation of liability section applies whether the alleged liability is based on contract, tort,
                negligence, strict liability, or any other basis, even if we have been advised of the possibility of such
                damage.</p>

            <h4><i class="fas fa-sync-alt text-primary mr-2"></i> Changes to Terms</h4>
            <p>We reserve the right, at our sole discretion, to modify or replace these Terms at any time. If a revision is
                material we will try to provide at least 30 days' notice prior to any new terms taking effect. What
                constitutes a material change will be determined at our sole discretion.</p>
            <p>By continuing to access or use our Service after those revisions become effective, you agree to be bound by
                the revised terms. If you do not agree to the new terms, please stop using the Service.</p>

            <h4><i class="fas fa-envelope text-primary mr-2"></i> Contact Us</h4>
            <p>If you have any questions about these Terms, please contact us at:</p>
            <p>
                <strong>Your Company</strong><br>
                123 Terms Avenue<br>
                Legal City, LC 12345<br>
                Email: legal@yourcompany.com<br>
                Phone: (123) 456-7890
            </p>
        </div>
    </div>
@endsection
