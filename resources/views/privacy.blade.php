@extends('layouts.website')

@section('content')
    @include('partials.navigation')

    <!-- Hero Section -->
    <div class="container text-center mt-5">
        <h3>Privacy Policy</h3>
        <p class="lead">Last updated: June 30, 2023</p>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="policy-card">
            <p>At Your Company, we are committed to protecting your privacy. This Privacy Policy explains how we collect,
                use, disclose, and safeguard your information when you visit our website or use our services.</p>

            <h4><i class="fas fa-info-circle text-primary mr-2"></i> Information We Collect</h4>
            <p>We may collect personal information that you voluntarily provide to us when you:</p>
            <ul>
                <li>Register on our site</li>
                <li>Place an order</li>
                <li>Subscribe to our newsletter</li>
                <li>Fill out a form</li>
                <li>Contact us directly</li>
            </ul>
            <p>The types of personal information we collect may include:</p>
            <ul>
                <li>Name and contact information (email, phone number, address)</li>
                <li>Demographic information (age, gender, preferences)</li>
                <li>Payment and transaction information</li>
                <li>Technical data (IP address, browser type, device information)</li>
            </ul>

            <h4><i class="fas fa-cookie-bite text-primary mr-2"></i> Use of Cookies and Tracking Technologies</h4>
            <p>We use cookies and similar tracking technologies to enhance your experience on our site. Cookies are small
                files that a site transfers to your computer's hard drive through your web browser that enables the site's
                systems to recognize your browser and capture and remember certain information.</p>
            <p>We use cookies to:</p>
            <ul>
                <li>Understand and save user's preferences for future visits</li>
                <li>Compile aggregate data about site traffic and interactions</li>
                <li>Improve our website and user experience</li>
            </ul>

            <h4><i class="fas fa-shield-alt text-primary mr-2"></i> How We Use Your Information</h4>
            <p>We may use the information we collect from you in the following ways:</p>
            <ul>
                <li>To personalize your experience and respond to your individual needs</li>
                <li>To improve our website based on the feedback we receive from you</li>
                <li>To process transactions quickly and securely</li>
                <li>To send periodic emails regarding your order or other products and services</li>
                <li>To follow up after correspondence (live chat, email or phone inquiries)</li>
            </ul>

            <h4><i class="fas fa-lock text-primary mr-2"></i> Data Security</h4>
            <p>We implement a variety of security measures to maintain the safety of your personal information:</p>
            <ul>
                <li>All transactions are processed through a gateway provider and are not stored or processed on our servers
                </li>
                <li>We use regular malware scanning</li>
                <li>Your personal information is contained behind secured networks</li>
                <li>Only authorized personnel have access to your information</li>
                <li>We use encryption technology for sensitive data transmission</li>
            </ul>

            <h4><i class="fas fa-exchange-alt text-primary mr-2"></i> Third-Party Disclosure</h4>
            <p>We do not sell, trade, or otherwise transfer your personally identifiable information to outside parties
                unless we provide users with advance notice. This does not include website hosting partners and other
                parties who assist us in operating our website, conducting our business, or serving our users, so long as
                those parties agree to keep this information confidential.</p>

            <h4><i class="fas fa-user-edit text-primary mr-2"></i> Your Rights</h4>
            <p>Depending on your location, you may have the following rights regarding your personal data:</p>
            <ul>
                <li>The right to access - You can request copies of your personal data</li>
                <li>The right to rectification - You can request correction of inaccurate data</li>
                <li>The right to erasure - You can request deletion of your personal data</li>
                <li>The right to restrict processing - You can request limitations on how we process your data</li>
                <li>The right to object to processing - You can object to certain types of processing</li>
                <li>The right to data portability - You can request transfer of your data to another organization</li>
            </ul>

            <h4><i class="fas fa-envelope text-primary mr-2"></i> Contact Us</h4>
            <p>If you have any questions about this Privacy Policy, please contact us at:</p>
            <p>
                <strong>Your Company</strong><br>
                123 Privacy Lane<br>
                Data City, DC 12345<br>
                Email: privacy@yourcompany.com<br>
                Phone: (123) 456-7890
            </p>
        </div>
    </div>
@endsection
