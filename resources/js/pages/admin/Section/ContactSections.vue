<template>
  <DashboardHeader title="Contact Us Page Sections">
    <div class="header-toolbar d-flex align-items-center">
      <!-- Create Block Button -->
      <router-link
        :to="{ name: 'CreateSectionBuilder' }"
        class="btn btn-sm btn-primary shadow-sm mr-2"
        title="Create New Visual Block Section"
      >
        <i class="fas fa-plus mr-1"></i>
        <span>Create Block Section</span>
      </router-link>

      <!-- View Contact on Storefront -->
      <a
        href="/contact"
        target="_blank"
        class="btn btn-sm btn-outline-primary header-live-btn shadow-sm"
        title="View Live Contact Us Page"
      >
        <i class="fas fa-external-link-alt mr-1"></i>
        <span>Live Contact Page</span>
      </a>
    </div>
  </DashboardHeader>

  <section class="content pb-5">
    <div class="container-fluid">
      <!-- Hero Overview Banner -->
      <div class="card contact-overview-card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
              <span class="badge badge-light px-3 py-1 font-weight-bold text-uppercase mb-2 text-primary">
                Storefront &gt; Contact Us
              </span>
              <h4 class="font-weight-bold text-dark mb-1">
                Visual Flow &amp; Slot Injections for Contact Page
              </h4>
              <p class="text-muted mb-0 font-14">
                Insert frequently asked questions (Accordion Block), regional showroom branches, emergency response banners, or support cards around native contact modules.
              </p>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="badge badge-info p-2 font-13 shadow-sm">
                <i class="fas fa-layer-group mr-1"></i> 3 Native Modules + 4 Slot Zones
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Unified Layout Pipeline Component -->
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div><h5 class="mb-1">Native contact content</h5><p class="text-muted mb-0">Edit form labels, contact hours, topic cards, sidebar support and footer copy.</p></div>
          <router-link v-if="contactSection" :to="{ name: 'UpdateSection', params: { id: contactSection.id } }" class="btn btn-primary"><i class="fas fa-edit mr-1"></i>Edit contact page content</router-link>
          <span v-else class="text-muted">Contact content section is being initialized. Refresh this page in a moment.</span>
        </div>
      </div>

      <PageSectionPipeline
        page-key="contact"
        page-title="Contact Us Page Flow"
        page-subtitle="Configure where custom block builder sections appear across the Contact Us page."
        :native-list="contactNativeList"
        first-slot-key="before:hero"
        @saved="onPipelineSaved"
      />

      <!-- Native Modules Reference Card -->
      <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white border-bottom py-3">
          <h5 class="mb-0 font-weight-bold text-dark">
            <i class="fas fa-info-circle text-primary mr-2"></i>
            Native Contact Page Modules Reference Guide
          </h5>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="thead-light">
                <tr>
                  <th style="width: 60px;">#</th>
                  <th style="width: 240px;">Native Module</th>
                  <th>Description</th>
                  <th style="width: 180px;">Boundary Slots</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(mod, idx) in contactNativeList" :key="mod.key">
                  <td class="font-weight-bold text-muted">{{ idx + 1 }}</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="mod-icon-pill mr-2">
                        <i :class="mod.icon"></i>
                      </div>
                      <span class="font-weight-bold text-dark">{{ mod.title }}</span>
                    </div>
                  </td>
                  <td class="text-muted font-13">{{ mod.desc }}</td>
                  <td>
                    <span class="badge badge-secondary font-weight-normal py-1 px-2">
                      after:{{ mod.key }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import axios from 'axios';
import DashboardHeader from '@/components/DashboardHeader.vue';
import PageSectionPipeline from './builder/PageSectionPipeline.vue';

// 3 Native modules of AIRE's Contact Us Page
const contactNativeList = [
  {
    key: 'hero',
    title: 'Atmospheric Hero Banner',
    icon: 'fas fa-headset',
    badge: 'Hero Section',
    desc: 'Top header badge, clean air headline, consultation introduction paragraph, and 24-hour response guarantee pill.'
  },
  {
    key: 'toolbar',
    title: 'Breadcrumbs & Quick Contact Toolbar',
    icon: 'fas fa-phone-alt',
    badge: 'Quick Contact',
    desc: 'Breadcrumb navigation with one-click direct telephone and email links.'
  },
  {
    key: 'contact_form',
    title: 'Inquiry Form, Channels & Direct Support',
    icon: 'fas fa-envelope-open-text',
    badge: 'Form & Channels',
    desc: 'Global headquarters information card, operating hours, social community links, commercial IAQ topic boxes, and inquiry message form.'
  }
];
const contactSection = ref(null);
onMounted(async () => {
  try {
    const response = await axios.get('/api/sections', { params: { per_page: 100 } });
    const sections = response.data.data?.data || response.data.data || [];
    contactSection.value = sections.find(section => section.name === 'contact_page') || null;
  } catch (error) { console.error('Could not load contact page section', error); }
});

function onPipelineSaved() {
  console.log('Contact Us page layout pipeline updated and cached.');
}
</script>

<style scoped>
.contact-overview-card {
  background: linear-gradient(135deg, #f0fdf4 0%, #e0f2fe 100%);
  border-left: 4px solid #059669 !important;
  border-radius: 12px;
}

.mod-icon-pill {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  background: #f1f5f9;
  color: #059669;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 14px;
}

.font-13 {
  font-size: 13px;
}

.font-14 {
  font-size: 14px;
}
</style>

