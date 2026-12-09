<template>
    <DashboardHeader title="General Settings" />

    <section class="container py-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <!-- Tabs Navigation -->
                <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="branding-tab" data-toggle="tab" href="#branding"
                            role="tab">Branding</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="general-tab" data-toggle="tab" href="#general" role="tab">General</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="appearance-tab" data-toggle="tab" href="#appearance" role="tab">Appearance</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="mail-tab" data-toggle="tab" href="#mail" role="tab">Mail</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="security-tab" data-toggle="tab" href="#security" role="tab">Security</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" id="social-tab" data-toggle="tab" href="#social" role="tab">Social</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="seo-tab" data-toggle="tab" href="#seo" role="tab">SEO</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="opengraph-tab" data-toggle="tab" href="#opengraph" role="tab">Open
                            Graph</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="twittercard-tab" data-toggle="tab" href="#twittercard"
                            role="tab">Twitter Card</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="units-tab" data-toggle="tab" href="#units" role="tab">
                            <i class="fas fa-ruler-combined mr-1"></i> Units &amp; Display
                        </a>
                    </li>
                </ul>

                <!-- Tabs Content -->
                <form @submit.prevent="submitSettings" class="tab-content mt-4">

                    <!-- Branding Tab -->
                    <div class="tab-pane fade show active" id="branding" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Store Logo</label>
                                <Vue3Dropzone v-model="logoFile" v-model:previews="logoPreview" mode="edit"
                                    :allowSelectOnPreview="true" :maxFiles="1" />
                                <small class="text-muted d-block mt-1">Recommended: 200 × 60px or 250 × 68px (Transparent PNG / SVG, max-height 28px display)</small>

                                <div v-if="logoPreview.length" class="mt-2">
                                    <img :src="logoPreview[0]" alt="Logo Preview" class="bg-dark img-thumbnail"
                                        style="width:120px;height:auto;" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Footer Logo</label>
                                <Vue3Dropzone v-model="footerLogoFile" v-model:previews="footerLogoPreview" mode="edit"
                                    :allowSelectOnPreview="true" :maxFiles="1" />
                                <small class="text-muted d-block mt-1">Recommended: 200 × 60px or 250 × 68px (Transparent PNG / SVG, max-height 34px display)</small>

                                <div v-if="footerLogoPreview.length" class="mt-2">
                                    <img :src="footerLogoPreview[0]" alt="Footer Logo Preview" class="img-thumbnail"
                                        style="width:120px;height:auto;" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Store Icon (Favicon)</label>
                                <Vue3Dropzone v-model="faviconFile" v-model:previews="faviconPreview" mode="edit"
                                    :allowSelectOnPreview="true" :maxFiles="1" />
                                <small class="text-muted d-block mt-1">Recommended: 64 × 64px or 32 × 32px (PNG / ICO)</small>

                                <div v-if="faviconPreview.length" class="mt-2">
                                    <img :src="faviconPreview[0]" alt="Favicon Preview" class="img-thumbnail"
                                        style="width:40px;height:40px;" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Brand Name</label>
                                <input v-model="form.brand_name" type="text" class="form-control" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Footer Description / Tagline</label>
                                <textarea v-model="form.footer_description" class="form-control" rows="2"
                                    placeholder="e.g. Technological mastery in every breath. Leading the future of high-purity air environments for a healthier planet."></textarea>
                                <small class="text-muted">Displayed under the footer logo on the storefront.</small>
                            </div>
                        </div>
                    </div>

                    <!-- General Tab -->
                    <div class="tab-pane fade" id="general" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Address</label>
                                <textarea v-model="form.address" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input v-model="form.email" type="email" class="form-control" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone</label>
                                <input v-model="form.phone" type="text" class="form-control" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">State</label>
                                <input v-model="form.state" type="text" class="form-control" />
                            </div>
                            <div class="col-md-6"></div>
                            <div class="col-md-6">
                                <label class="form-label">Breadcrumb Image</label>
                                <Vue3Dropzone v-model="BreadcrumbFile" v-model:previews="BreadcrumbFilePreview"
                                    mode="edit" :allowSelectOnPreview="true" :maxFiles="1" />
                                <small class="text-muted">Recommended:1351 × 300px</small>

                                <div v-if="BreadcrumbFilePreview.length" class="mt-2">
                                    <img :src="BreadcrumbFilePreview[0]" alt="Favicon Preview" height="300"
                                        class="img-thumbnail" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Appearance Tab -->
                    <div class="tab-pane fade" id="appearance" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Global Category Features Visibility</label>
                                <div class="custom-control custom-switch mt-2">
                                    <input type="checkbox" class="custom-control-input" id="showCategoryFeaturesGlobally" v-model="form.show_category_features_globally" :true-value="1" :false-value="0">
                                    <label class="custom-control-label" for="showCategoryFeaturesGlobally">Show Features on Category Pages</label>
                                </div>
                                <small class="text-muted d-block mt-1">If disabled, category features will be hidden across the entire storefront, overriding individual category settings.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Back to Top Button</label>
                                <div class="custom-control custom-switch mt-2">
                                    <input type="checkbox" class="custom-control-input" id="showBackToTop" v-model="form.show_back_to_top" :true-value="1" :false-value="0">
                                    <label class="custom-control-label" for="showBackToTop">Show Back to Top Button</label>
                                </div>
                                <small class="text-muted d-block mt-1">Show a floating button on storefront pages to quickly scroll back to the top.</small>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label font-weight-bold">Popular Searches (Search Modal)</label>
                                <textarea v-model="form.popular_searches" class="form-control" rows="3"
                                    placeholder="e.g. Air Purifier, ERV, Cleanroom, Hospital HVAC, PM2.5 Removal, Model BAP-500"></textarea>
                                <small class="text-muted d-block mt-1">
                                    Enter comma-separated keywords or phrases to show as clickable suggestion chips in the search popup modal.
                                    <br>
                                    <em>Note: Leave this blank to automatically auto-generate popular searches from your active product categories, filter options, and products.</em>
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Mail Tab -->
                    <div class="tab-pane fade" id="mail" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mail Protocol</label>
                                <select v-model="form.mail_protocol" class="form-control">
                                    <option value="smtp">SMTP</option>
                                    <option value="mail">Mail</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Receive Mail Address</label>
                                <input v-model="form.mail_address" type="email" class="form-control" />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Send From Mail Address</label>
                                <input v-model="form.send_from" type="email" class="form-control" />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">SMTP Host</label>
                                <input v-model="form.smtp_host" type="text" class="form-control" />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">SMTP Username</label>
                                <input v-model="form.smtp_username" type="text" class="form-control" />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">SMTP Password</label>
                                <input v-model="form.smtp_password" type="password" class="form-control"
                                    autocomplete="new-password" />
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">SMTP Port</label>
                                <input v-model="form.smtp_port" type="text" class="form-control" />
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">SMTP Timeout</label>
                                <input v-model="form.smtp_timeout" type="text" class="form-control" />
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">SMTP Crypto</label>
                                <select v-model="form.smtp_crypto" class="form-control">
                                    <option value="ssl">SSL</option>
                                    <option value="tls">TLS</option>
                                    <option value="">None</option>
                                </select>
                            </div>

                            <!-- Test SMTP Delivery Section -->
                            <div class="col-12 mt-3 pt-3 border-top">
                                <h6 class="font-weight-bold text-dark mb-1"><i class="fas fa-paper-plane mr-2 text-primary"></i>Test SMTP Delivery</h6>
                                <p class="text-muted small mb-2">Send a real-time test email to verify your SMTP connection credentials and inbox delivery.</p>
                                <div class="input-group" style="max-width: 480px;">
                                    <input v-model="testEmailRecipient" type="email" class="form-control" placeholder="Enter recipient email (e.g. your email)" />
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-primary" :disabled="sendingTestEmail || !testEmailRecipient" @click="sendTestEmail">
                                            <span v-if="sendingTestEmail" class="spinner-border spinner-border-sm mr-1"></span>
                                            <i v-else class="fas fa-paper-plane mr-1"></i>
                                            Send Test Email
                                        </button>
                                    </div>
                                </div>
                                <div v-if="testEmailResult" class="mt-2 alert small p-2" :class="testEmailResult.success ? 'alert-success' : 'alert-danger'" role="alert">
                                    <strong>{{ testEmailResult.success ? 'Delivered:' : 'Failed:' }}</strong> {{ testEmailResult.message }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Security Tab -->
                    <div class="tab-pane fade" id="security" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-12 mb-3">
                                <div class="form-check">
                                    <input v-model="form.use_recaptcha" :checked="form.use_recaptcha == 1"
                                        type="checkbox" class="form-check-input" id="useRecaptcha">
                                    <label class="form-check-label" for="useRecaptcha">
                                        Enable Google reCAPTCHA
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">reCAPTCHA Site Key</label>
                                <input v-model="form.nocaptcha_sitekey" type="text" class="form-control"
                                    placeholder="Enter Site Key" />
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">reCAPTCHA Secret Key</label>
                                <input v-model="form.nocaptcha_secret" type="text" class="form-control"
                                    placeholder="Enter Secret Key" />
                            </div>
                        </div>
                    </div>

                    <!-- Social Tab -->
                    <div class="tab-pane fade" id="social" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Facebook URL</label>
                                <input v-model="form.fb_url" type="url" class="form-control"
                                    placeholder="https://facebook.com/..." />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Twitter URL</label>
                                <input v-model="form.twitter_url" type="url" class="form-control"
                                    placeholder="https://twitter.com/..." />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Linkedin URL</label>
                                <input v-model="form.linkedin_url" type="url" class="form-control"
                                    placeholder="https://linkedin.com/..." />
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Instagram URL</label>
                                <input v-model="form.instagram_url" type="url" class="form-control"
                                    placeholder="https://instagram.com/..." />
                            </div>

                            <!-- Mobile App Store Section -->
                            <div class="col-12 mt-4">
                                <h6 class="font-weight-bold text-primary border-bottom pb-2">
                                    <i class="fas fa-mobile-alt mr-1"></i> Mobile App Store Links (Footer)
                                </h6>
                            </div>
                            <div class="col-md-12 mb-2">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="showAppDownloadLinks"
                                        v-model="form.show_app_download_links" :true-value="1" :false-value="0">
                                    <label class="custom-control-label font-weight-bold" for="showAppDownloadLinks">
                                        Show Mobile App Download Badges in Footer
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Google Play Store URL</label>
                                <input v-model="form.google_play_url" type="text" class="form-control"
                                    placeholder="https://play.google.com/store/apps/details?id=..." />
                                <small class="text-muted">Link for Google Play store badge in footer.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Apple App Store URL</label>
                                <input v-model="form.app_store_url" type="text" class="form-control"
                                    placeholder="https://apps.apple.com/app/..." />
                                <small class="text-muted">Link for App Store badge in footer.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Google Play Badge Image (Optional)</label>
                                <Vue3Dropzone v-model="googlePlayImageFile" v-model:previews="googlePlayImagePreview"
                                    mode="edit" :allowSelectOnPreview="true" :maxFiles="1" />
                                <small class="text-muted d-block mt-1">Leave empty to use default Google Play badge.</small>
                                <div v-if="googlePlayImagePreview.length" class="mt-2">
                                    <img :src="googlePlayImagePreview[0]" alt="Google Play Preview" class="img-thumbnail"
                                        style="max-height:45px;" />
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">App Store Badge Image (Optional)</label>
                                <Vue3Dropzone v-model="appStoreImageFile" v-model:previews="appStoreImagePreview"
                                    mode="edit" :allowSelectOnPreview="true" :maxFiles="1" />
                                <small class="text-muted d-block mt-1">Leave empty to use default App Store badge.</small>
                                <div v-if="appStoreImagePreview.length" class="mt-2">
                                    <img :src="appStoreImagePreview[0]" alt="App Store Preview" class="img-thumbnail"
                                        style="max-height:45px;" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SEO Tab -->
                    <div class="tab-pane fade" id="seo" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label d-flex justify-content-between align-items-center">
                                    <span>Meta Title</span>
                                    <span class="badge badge-light text-muted">{{ form.meta_title ? form.meta_title.length : 0 }}/60 chars</span>
                                </label>
                                <input v-model="form.meta_title" type="text" class="form-control" placeholder="Store or site title" />
                                <small class="text-muted">Recommended: 50–60 characters for optimal search snippet display.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Meta Keyword</label>
                                <input v-model="form.meta_keyword" type="text" class="form-control" placeholder="comma-separated keywords" />
                            </div>
                            <div class="col-md-12">
                                <label class="form-label d-flex justify-content-between align-items-center">
                                    <span>Meta Description</span>
                                    <span class="badge badge-light text-muted">{{ form.meta_description ? form.meta_description.length : 0 }}/160 chars</span>
                                </label>
                                <textarea v-model="form.meta_description" class="form-control" rows="2" placeholder="Brief summary of your site"></textarea>
                                <small class="text-muted">Recommended: 150–160 characters for high search result click-through rates.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Meta Author</label>
                                <input v-model="form.meta_author" type="text" class="form-control" placeholder="e.g. Aire Industries" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Meta News Keywords</label>
                                <input v-model="form.meta_news_keywords" type="text" class="form-control" placeholder="news, updates" />
                            </div>

                            <!-- Search Console & Analytics Integration -->
                            <div class="col-12 mt-4">
                                <h6 class="font-weight-bold text-primary border-bottom pb-2">
                                    <i class="fas fa-chart-line mr-1"></i> Webmaster & Search Analytics
                                </h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Google Site Verification Token</label>
                                <input v-model="form.google_site_verification" type="text" class="form-control"
                                    placeholder="e.g. aBcDeFgHiJkLmNoPqRsTuVwXyZ012345" />
                                <small class="text-muted">Verification code from Google Search Console &lt;meta&gt; tag.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Google Analytics 4 / Measurement ID</label>
                                <input v-model="form.google_analytics_id" type="text" class="form-control"
                                    placeholder="e.g. G-XXXXXXXXXX" />
                                <small class="text-muted">Google Analytics 4 measurement ID for visitor tracking.</small>
                            </div>
                        </div>
                    </div>

                    <!-- Open Graph Tab -->
                    <div class="tab-pane fade" id="opengraph" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">OG Type</label>
                                <input v-model="form.og_type" type="text" class="form-control"
                                    placeholder="e.g. website" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">OG Title</label>
                                <input v-model="form.og_title" type="text" class="form-control" />
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">OG Description</label>
                                <textarea v-model="form.og_description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">OG Image</label>
                                <Vue3Dropzone v-model="ogImageFile" v-model:previews="ogImagePreview" mode="edit"
                                    :allowSelectOnPreview="true" :maxFiles="1" />
                                <small class="text-muted d-block mt-1">Recommended: 1200 × 630px (Standard social share banner, 1.91:1)</small>

                                <div v-if="ogImagePreview.length" class="mt-2">
                                    <img :src="ogImagePreview[0]" alt="OG Image Preview" class="img-thumbnail"
                                        style="max-width:250px;height:auto;" />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">OG Image Width</label>
                                <input min="0" v-model="form.og_image_width" type="number" class="form-control" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">OG Image Height</label>
                                <input min="0" v-model="form.og_image_height" type="number" class="form-control" />
                            </div>
                        </div>
                    </div>

                    <!-- Twitter Card Tab -->
                    <div class="tab-pane fade" id="twittercard" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Twitter Card Type</label>
                                <input v-model="form.twitter_card" type="text" class="form-control"
                                    placeholder="e.g. summary_large_image" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Twitter / X Username / Handle</label>
                                <input v-model="form.twitter_handle" type="text" class="form-control"
                                    placeholder="e.g. @AireIAQ" />
                                <small class="text-muted">Used for twitter:site and twitter:creator attribution tags.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Twitter Title</label>
                                <input v-model="form.twitter_title" type="text" class="form-control" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Twitter Domain</label>
                                <input v-model="form.twitter_domain" type="url" class="form-control" placeholder="https://yourdomain.com" />
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Twitter Description</label>
                                <textarea v-model="form.twitter_description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Twitter Image</label>
                                <Vue3Dropzone v-model="twitterImageFile" v-model:previews="twitterImagePreview"
                                    mode="edit" :allowSelectOnPreview="true" :maxFiles="1" />
                                <small class="text-muted d-block mt-1">Recommended: 1200 × 628px or 1200 × 600px (Summary large image, ~2:1)</small>
                                <div v-if="twitterImagePreview.length" class="mt-2">
                                    <img :src="twitterImagePreview[0]" alt="Twitter Image Preview" class="img-thumbnail"
                                        style="max-width:250px;height:auto;" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Units & Display Standards Tab -->
                    <div class="tab-pane fade" id="units" role="tabpanel">
                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                            <div>
                                <h5 class="font-weight-bold mb-1">All Units — Default Display Standards</h5>
                                <small class="text-muted">Recommended primary unit for the Bangladesh storefront. Select the active display unit for each category.</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" @click="resetUnitDefaults">
                                <i class="fas fa-undo mr-1"></i> Reset to BD Defaults
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm table-hover mb-0">
                                <thead class="thead-dark">
                                    <tr>
                                        <th style="width: 16%;">Category</th>
                                        <th style="width: 28%;">Attributes</th>
                                        <th style="width: 20%;">Default Display</th>
                                        <th style="width: 14%;">Alternative Unit(s)</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in unitStandards" :key="item.key">
                                        <td class="align-middle font-weight-bold">{{ item.label }}</td>
                                        <td class="align-middle text-muted small">{{ item.attributes }}</td>
                                        <td class="align-middle">
                                            <select v-if="item.options.length > 1"
                                                v-model="unitSelections[item.key]"
                                                class="custom-select custom-select-sm font-weight-bold">
                                                <option v-for="opt in item.options" :key="opt" :value="opt">
                                                    {{ opt === 'BDT' ? 'BDT (৳)' : opt }}
                                                </option>
                                            </select>
                                            <span v-else class="badge badge-light border px-2 py-1 font-weight-bold">
                                                {{ item.default_display }}
                                            </span>
                                        </td>
                                        <td class="align-middle text-muted small">{{ item.alternatives }}</td>
                                        <td class="align-middle text-muted small">{{ item.notes }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-5 text-end">
                        <button type="submit" class="btn btn-primary px-5">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</template>
<script setup>
import DashboardHeader from '@/components/DashboardHeader.vue';
import { useToast } from '@/composables/useToast';
import { getImageCacheUrl } from '@/layouts/helpers/helpers';
import Vue3Dropzone from '@jaxtheprime/vue3-dropzone';
import '@jaxtheprime/vue3-dropzone/dist/style.css';
import axios from 'axios';
import { onMounted, ref } from 'vue';

/**
 * Global Settings Management Page
 *
 * Allows administrators to update site-wide settings including:
 * - Store information (address, contact details)
 * - Branding assets (logos, favicon, breadcrumb, OG/Twitter images)
 * - Mail server configuration
 * - Social media links
 * - SEO & Open Graph metadata
 * - reCAPTCHA security settings
 *
 * Settings are fetched from the backend on mount and submitted as multipart/form-data.
 */

const toast = useToast();
const unitStandards = ref([]);
const unitSelections = ref({});

const fetchUnitStandards = async () => {
    try {
        const { data } = await axios.get('/api/settings/unit-standards');
        const list = data.data || [];
        unitStandards.value = list;
        const map = {};
        list.forEach(item => {
            map[item.key] = item.selected || item.default_display;
        });
        unitSelections.value = map;
    } catch (e) {
        console.error('Failed to load unit standards:', e);
    }
};

const resetUnitDefaults = () => {
    const map = {};
    unitStandards.value.forEach(item => {
        map[item.key] = item.default_display;
    });
    unitSelections.value = map;
    toast.info('Reset to Bangladesh default display standards. Click Save Settings to apply.');
};

// Main form state - contains all text, email, URL, and boolean settings
const form = ref({
    address: '',
    email: '',
    phone: '',
    state: '',
    brand_name: '',
    footer_description: '',
    show_category_features_globally: 1,
    show_back_to_top: 1,
    popular_searches: '',
    mail_protocol: '',
    mail_address: '',
    send_from: '',
    smtp_host: '',
    smtp_username: '',
    smtp_password: '',
    smtp_port: '',
    smtp_timeout: '',
    smtp_crypto: '',
    fb_url: '',
    twitter_url: '',
    linkedin_url: '',
    instagram_url: '',
    // Mobile App Store Links
    google_play_url: '',
    app_store_url: '',
    show_app_download_links: 1,
    meta_title: '',
    meta_keyword: '',
    meta_description: '',
    meta_author: '',
    meta_news_keywords: '',
    // Search Console & Webmaster
    google_site_verification: '',
    google_analytics_id: '',
    og_type: '',
    og_title: '',
    og_description: '',
    og_image_width: '',
    og_image_height: '',
    twitter_card: '',
    twitter_handle: '',
    twitter_title: '',
    twitter_description: '',
    twitter_domain: '',
    // Security / reCAPTCHA
    use_recaptcha: false,
    nocaptcha_sitekey: '',
    nocaptcha_secret: '',
});

// Dropzone file references (new uploads)
const logoFile = ref([]);
const footerLogoFile = ref([]);
const faviconFile = ref([]);
const BreadcrumbFile = ref([]);
const ogImageFile = ref([]);
const twitterImageFile = ref([]);
const googlePlayImageFile = ref([]);
const appStoreImageFile = ref([]);

// Preview URLs for currently saved images
const logoPreview = ref([]);
const footerLogoPreview = ref([]);
const faviconPreview = ref([]);
const BreadcrumbFilePreview = ref([]);
const ogImagePreview = ref([]);
const twitterImagePreview = ref([]);
const googlePlayImagePreview = ref([]);
const appStoreImagePreview = ref([]);

// Fetch all settings from database and populate form + previews
const fetchSettings = async () => {
    try {
        const { data } = await axios.get('/api/settings');
        const settings = data.data || [];

        settings.forEach(s => {
            const key = s.label;
            const value = s.value;

            // Populate text/numeric fields
            if (form.value.hasOwnProperty(key)) {
                if (key === 'use_recaptcha') {
                    form.value[key] = value === '1' || value === true;
                } else if (key === 'show_category_features_globally' || key === 'show_back_to_top' || key === 'show_app_download_links') {
                    form.value[key] = Number(value);
                } else {
                    form.value[key] = value ?? '';
                }
            }

            // Generate preview URLs for existing images
            if (key === 'store_logo' && value) logoPreview.value = [getImageCacheUrl(value)];
            if (key === 'footer_logo' && value) footerLogoPreview.value = [getImageCacheUrl(value)];
            if (key === 'store_icon' && value) faviconPreview.value = [getImageCacheUrl(value)];
            if (key === 'breadcrumb' && value) BreadcrumbFilePreview.value = [getImageCacheUrl(value)];
            if (key === 'og_image' && value) ogImagePreview.value = [getImageCacheUrl(value)];
            if (key === 'twitter_image' && value) twitterImagePreview.value = [getImageCacheUrl(value)];
            if (key === 'google_play_image' && value) googlePlayImagePreview.value = [getImageCacheUrl(value)];
            if (key === 'app_store_image' && value) appStoreImagePreview.value = [getImageCacheUrl(value)];
        });
    } catch (e) {
        toast.validationError(e);
    }
};

// Fetch reCAPTCHA-specific settings (from config, not DB)
const fetchSecuritySettings = async () => {
    try {
        const { data } = await axios.get('/api/settings/security');
        form.value.use_recaptcha = data.use_recaptcha;
        form.value.nocaptcha_sitekey = data.nocaptcha_sitekey;
        form.value.nocaptcha_secret = data.nocaptcha_secret;
    } catch (e) {
        toast.validationError(e);
    }
};

// Submit all settings (text + new file uploads)
const submitSettings = async () => {
    const payload = new FormData();

    // Append all form fields (convert boolean to '1'/'0' for backend)
    Object.entries(form.value).forEach(([key, value]) => {
        if (typeof value === 'boolean') {
            payload.append(key, value ? '1' : '0');
        } else {
            payload.append(key, value ?? '');
        }
    });

    if (Object.keys(unitSelections.value).length > 0) {
        payload.append('display_units', JSON.stringify(unitSelections.value));
    }

    // Append new uploaded files only if selected
    if (logoFile.value[0]?.file) payload.append('store_logo', logoFile.value[0].file);
    if (footerLogoFile.value[0]?.file) payload.append('footer_logo', footerLogoFile.value[0].file);
    if (faviconFile.value[0]?.file) payload.append('store_icon', faviconFile.value[0].file);
    if (BreadcrumbFile.value[0]?.file) payload.append('breadcrumb', BreadcrumbFile.value[0].file);
    if (ogImageFile.value[0]?.file) payload.append('og_image', ogImageFile.value[0].file);
    if (twitterImageFile.value[0]?.file) payload.append('twitter_image', twitterImageFile.value[0].file);
    if (googlePlayImageFile.value[0]?.file) payload.append('google_play_image', googlePlayImageFile.value[0].file);
    if (appStoreImageFile.value[0]?.file) payload.append('app_store_image', appStoreImageFile.value[0].file);

    // if remove any one
    if (!logoPreview.value[0]) payload.append('remove_store_logo', 1);
    if (!footerLogoPreview.value[0]) payload.append('remove_footer_logo', 1);
    if (!faviconPreview.value[0]) payload.append('remove_store_icon', 1);
    if (!BreadcrumbFilePreview.value[0]) payload.append('remove_breadcrumb', 1);
    if (!ogImagePreview.value[0]) payload.append('remove_og_image', 1);
    if (!twitterImagePreview.value[0]) payload.append('remove_twitter_image', 1);
    if (!googlePlayImagePreview.value[0]) payload.append('remove_google_play_image', 1);
    if (!appStoreImagePreview.value[0]) payload.append('remove_app_store_image', 1);
    try {
        await axios.post('/api/settings/update', payload, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });
        toast.success('Settings saved successfully');
    } catch (error) {
        toast.validationError(error);
    }
};

// Test SMTP Email Delivery
const testEmailRecipient = ref('');
const sendingTestEmail = ref(false);
const testEmailResult = ref(null);

const sendTestEmail = async () => {
    if (!testEmailRecipient.value) return;
    sendingTestEmail.value = true;
    testEmailResult.value = null;
    try {
        const { data } = await axios.post('/api/settings/test-mail', {
            email: testEmailRecipient.value
        });
        testEmailResult.value = { success: true, message: data.message || 'Test email delivered successfully!' };
        toast.success(data.message || 'Test email delivered successfully!');
    } catch (e) {
        const errorMsg = e.response?.data?.message || e.message || 'Failed to send test email.';
        testEmailResult.value = { success: false, message: errorMsg };
        toast.error(errorMsg);
    } finally {
        sendingTestEmail.value = false;
    }
};

// Load data when component mounts
onMounted(() => {
    fetchSettings();
    fetchSecuritySettings();
    fetchUnitStandards();
});
</script>

<style scoped>
.form-check-input {
    transform: scale(1.2);
}
</style>
