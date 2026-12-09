<template>
  <div class="card card-primary card-outline">
    <div class="card-header"><h3 class="card-title">Contact page content</h3></div>
    <div class="card-body">
      <h5>Message form</h5>
      <div class="form-group"><label>Form title</label><input v-model="form.form_title" class="form-control"></div>
      <div class="form-group"><label>Form description</label><textarea v-model="form.form_description" class="form-control" rows="2"></textarea></div>
      <div class="row"><div v-for="field in ['name_label','email_field_label','phone_field_label','subject_label','message_label','submit_label']" :key="field" class="col-md-4 form-group"><label>{{ labels[field] }}</label><input v-model="form[field]" class="form-control"></div></div>
      <h5 class="mt-4">Direct channels</h5>
      <div class="row">
        <div v-for="field in ['badge','direct_title','direct_description','address_label','phone_label','email_label','hours_label','operating_hours','social_label']" :key="field" class="col-md-6 form-group">
          <label>{{ labels[field] }}</label><textarea v-if="field==='direct_description' || field==='operating_hours'" v-model="form[field]" class="form-control" rows="2"></textarea><input v-else v-model="form[field]" class="form-control">
        </div>
      </div>
      <h5 class="mt-3">Topic cards</h5>
      <div v-for="(topic,index) in form.topics" :key="index" class="border rounded p-3 mb-2">
        <div class="row"><div class="col-md-3 form-group"><label>Icon class</label><input v-model="topic.icon" class="form-control"></div><div class="col-md-9 form-group"><label>Title</label><input v-model="topic.title" class="form-control"></div></div>
        <div class="form-group"><label>Description</label><textarea v-model="topic.description" class="form-control" rows="2"></textarea></div>
        <button class="btn btn-sm btn-outline-danger" type="button" @click="form.topics.splice(index,1)">Remove card</button>
      </div>
      <button class="btn btn-sm btn-outline-primary" type="button" @click="form.topics.push({icon:'bi bi-chat-square-text',title:'',description:''})">Add topic card</button>
      <h5 class="mt-4">Sidebar support card</h5>
      <div class="row"><div class="col-md-4 form-group"><label>Title</label><input v-model="form.help_title" class="form-control"></div><div class="col-md-5 form-group"><label>Description</label><input v-model="form.help_description" class="form-control"></div><div class="col-md-3 form-group"><label>Button text</label><input v-model="form.help_button" class="form-control"></div></div>
      <h5 class="mt-4">Footer</h5>
      <div class="row"><div class="col-md-6 form-group"><label>Share label</label><input v-model="form.share_label" class="form-control"></div><div class="col-md-6 form-group"><label>Compliance text</label><input v-model="form.compliance_text" class="form-control"></div></div>
    </div>
  </div>
</template>
<script setup>
defineProps({ form: { type: Object, required: true } });
const labels = {name_label:'Name field label',email_field_label:'Email field label',phone_field_label:'Phone field label',subject_label:'Subject field label',message_label:'Message field label',submit_label:'Submit button',badge:'Direct card badge',direct_title:'Direct card title',direct_description:'Direct card description',address_label:'Address label',phone_label:'Phone label',email_label:'Email label',hours_label:'Hours label',operating_hours:'Operating hours',social_label:'Social links label'};
</script>
