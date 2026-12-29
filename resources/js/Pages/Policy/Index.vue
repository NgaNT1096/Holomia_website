<template>
  <div class="mt-10 sm:mt-0 overflow-auto">
    <h1 class="mt-2">Chính sách website (mục Pháp lý)</h1>

    <div v-if="!editing" class="bg-yellow-50 border border-yellow-300 rounded-md mt-6 p-4 text-sm">
      <div class="font-medium text-gray-800">Đang dùng cho Meta (không đổi đường dẫn, không xóa file)</div>
      <div class="mt-2">
        Chính sách bảo mật:
        <a class="text-indigo-600 underline" href="/privacy.html" target="_blank">{{ siteUrl }}/privacy.html</a>
      </div>
      <div class="mt-1">
        Điều khoản sử dụng:
        <a class="text-indigo-600 underline" href="/term_of_use.html" target="_blank">{{ siteUrl }}/term_of_use.html</a>
      </div>
      <div class="mt-2 text-gray-600">Hai file này là trang tĩnh, sửa nội dung trong bảng bên dưới không làm chúng thay đổi.</div>
    </div>

    <div v-if="!editing" class="bg-white shadow rounded-md mt-6 p-4">
      <table class="w-full text-sm">
        <tr class="text-left border-b">
          <th class="py-2">Thứ tự</th>
          <th>Tiêu đề</th>
          <th>Đường dẫn</th>
          <th>Trạng thái</th>
          <th>Xem trước</th>
          <th></th>
        </tr>
        <tr v-for="policy in policies" :key="policy.id" class="border-b">
          <td class="py-2">{{ policy.id_priority }}</td>
          <td>{{ policy.title_vn }}</td>
          <td><a :href="'/chinh-sach/' + policy.slug" target="_blank">/chinh-sach/{{ policy.slug }}</a></td>
          <td>{{ policy.is_published ? 'Đang hiển thị' : 'Đang ẩn' }}</td>
          <td class="whitespace-nowrap">
            <a class="text-indigo-600 underline mr-3" :href="previewUrl(policy, 'vn')" target="_blank">Tiếng Việt</a>
            <a class="text-indigo-600 underline" :href="previewUrl(policy, 'en')" target="_blank">English</a>
          </td>
          <td class="text-right">
            <button type="button" class="py-1 px-3 rounded-md text-white bg-indigo-600" @click="edit(policy)">Sửa</button>
          </td>
        </tr>
      </table>
    </div>

    <form v-else @submit.prevent="save" class="bg-white shadow rounded-md mt-6 p-6">
      <p class="text-sm mb-4">
        Phần <mark>tô vàng</mark> là chỗ cần điền. Bôi đen, gõ nội dung thật rồi bỏ định dạng (Format &gt; Clear formatting).
      </p>
      <div class="border rounded-md p-3 mb-4 text-sm">
        <div class="font-medium text-gray-700">Link xem trước (bản đã lưu)</div>
        <a class="text-indigo-600 underline mr-3" :href="previewUrl(editingPolicy, 'vn')" target="_blank">Tiếng Việt</a>
        <a class="text-indigo-600 underline" :href="previewUrl(editingPolicy, 'en')" target="_blank">English</a>
        <div class="mt-2 text-gray-600">Link công khai: {{ publicUrl(editingPolicy) }}</div>
      </div>
      <div class="text-red-500 mb-3" v-for="(error, key) in errors" :key="key">{{ error }}</div>

      <label class="block text-sm font-medium text-gray-700">Tiêu đề tiếng Việt</label>
      <input v-model="form.title_vn" type="text" class="w-full mb-3 border-gray-300 rounded-md" />
      <label class="block text-sm font-medium text-gray-700">Nội dung tiếng Việt</label>
      <tinymce-editor v-model="form.content_vn" :init="editorInit" :tinymce-script-src="tinymceScriptSrc" />

      <label class="block text-sm font-medium text-gray-700 mt-4">Tiêu đề tiếng Anh</label>
      <input v-model="form.title_en" type="text" class="w-full mb-3 border-gray-300 rounded-md" />
      <label class="block text-sm font-medium text-gray-700">Nội dung tiếng Anh (bỏ trống thì hiển thị tiếng Việt)</label>
      <tinymce-editor v-model="form.content_en" :init="editorInit" :tinymce-script-src="tinymceScriptSrc" />

      <label class="block text-sm font-medium text-gray-700 mt-4">Thứ tự</label>
      <input v-model="form.id_priority" type="number" min="0" class="mb-3 border-gray-300 rounded-md" />
      <label class="flex items-center mb-4">
        <input v-model="form.is_published" type="checkbox" class="mr-2" /> Hiển thị công khai
      </label>

      <div class="text-right">
        <button type="button" class="py-2 px-4 mr-2 rounded-md bg-gray-200" @click="editing = null">Quay lại</button>
        <button type="submit" class="py-2 px-4 rounded-md text-white bg-indigo-600" :disabled="form.processing">Lưu</button>
      </div>
    </form>
  </div>
</template>

<script>
import { tinymceScriptSrc, createTinyInit } from "@/config/tinymceDefaults";
import Layout from "@/Components/Layout";

export default {
  layout: Layout,
  props: {
    policies: Array,
    errors: Object
  },
  data() {
    return {
      tinymceScriptSrc,
      editorInit: createTinyInit(),
      editing: null,
      form: null
    };
  },
  computed: {
    siteUrl() {
      return window.location.origin;
    },
    editingPolicy() {
      return this.policies.find(policy => policy.id === this.editing);
    }
  },
  methods: {
    publicUrl(policy) {
      return window.location.origin + "/chinh-sach/" + policy.slug;
    },
    previewUrl(policy, lang) {
      return "/chinh-sach/" + policy.slug + "?lang=" + lang;
    },
    edit(policy) {
      this.editing = policy.id;
      this.form = this.$inertia.form({
        title_vn: policy.title_vn,
        title_en: policy.title_en,
        content_vn: policy.content_vn,
        content_en: policy.content_en || "",
        id_priority: policy.id_priority,
        is_published: policy.is_published
      });
    },
    save() {
      this.form.post(this.route("policy.update", this.editing), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
          this.editing = null;
          this.$toast.success("Đã lưu");
        }
      });
    }
  }
};
</script>
