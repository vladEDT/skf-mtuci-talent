<script setup lang="ts">
import { AccountSettings } from '@/features/account-settings';
import { FloatInput } from '@/shared/ui/float-input';
import { PageHero } from '@/shared/ui/page-hero';

import { useStaffProfile } from '../composables/useStaffProfile';

const {
  account,
  state,
  editing,
  busy,
  failure,
  preview,
  removed,
  edit,
  pick,
  remove,
  save,
  schema,
  errors,
} = useStaffProfile();
const adminUrl = useRuntimeConfig().public.adminUrl;
</script>
<template>
  <template v-if="account">
    <PageHero>
      <div class="flex flex-wrap items-center gap-5">
        <UAvatar
          class="size-20 rounded-full text-2xl ring-4 ring-white/25"
          :src="account.avatar || undefined"
          :alt="account.name || account.email"
        />
        <div class="min-w-0 flex-1 basis-52">
          <p class="text-xs font-bold tracking-wider text-violet-200 uppercase">
            Профиль сотрудника
          </p>
          <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-4xl">
            {{ account.name || 'Мой профиль' }}
          </h1>
          <p class="mt-1 text-sm text-violet-100">
            {{ account.position || 'Сотрудник университета' }}
          </p>
        </div>
        <UButton variant="outline" icon="i-lucide-pencil" size="lg" @click="edit"
          >Редактировать</UButton
        >
      </div>
    </PageHero>
    <div class="mt-5 grid items-start gap-5 md:grid-cols-[minmax(0,1fr)_340px]">
      <UCard as="section">
        <h2 class="mb-5 text-xl font-bold tracking-tight">Личные данные</h2>
        <dl
          class="grid gap-5 sm:grid-cols-2 [&_dt]:text-sm [&_dt]:text-subtle [&_dd]:mt-1 [&_dd]:font-semibold"
        >
          <div>
            <dt>Имя</dt>
            <dd>{{ account.first_name || 'Не указано' }}</dd>
          </div>
          <div>
            <dt>Фамилия</dt>
            <dd>{{ account.last_name || 'Не указана' }}</dd>
          </div>
          <div>
            <dt>Должность</dt>
            <dd>{{ account.position || 'Не указана' }}</dd>
          </div>
          <div>
            <dt>Подразделение</dt>
            <dd>{{ account.department || 'Не указано' }}</dd>
          </div>
        </dl>
        <UButton
          class="mt-6 lg:hidden"
          variant="soft"
          external
          :to="adminUrl"
          icon="i-lucide-panels-top-left"
          >Админка</UButton
        >
      </UCard>
      <UCard as="section"><AccountSettings /></UCard>
    </div>
    <UModal
      v-model:open="editing"
      title="Редактировать профиль"
      :dismissible="!busy"
      :close="!busy"
    >
      <template #body>
        <UForm :schema="schema" :state="state" class="grid gap-4" @submit="save">
          <UFormField name="avatar" :error="errors.avatar">
            <div class="flex flex-wrap items-center gap-4">
              <UAvatar
                :src="preview || (!removed && account.avatar) || undefined"
                :alt="account.name || account.email"
                class="size-16 rounded-full text-xl"
              />
              <div>
                <label
                  class="relative inline-flex cursor-pointer rounded-xl bg-lilac px-4 py-3 text-sm font-bold text-primary focus-within:ring-2 hover:bg-violet-100"
                  >Выбрать фото<input
                    type="file"
                    class="sr-only"
                    accept="image/jpeg,image/png,image/webp"
                    @change="pick"
                /></label>
                <UButton
                  v-if="preview || (!removed && account.avatar)"
                  color="error"
                  variant="ghost"
                  aria-label="Удалить фото"
                  icon="i-lucide-trash-2"
                  @click="remove"
                />
                <p class="mt-1 text-xs text-subtle">JPG, PNG или WebP до 2 МБ</p>
              </div>
            </div>
          </UFormField>
          <div class="grid gap-4 sm:grid-cols-2">
            <UFormField name="first_name" :error="errors.first_name"
              ><FloatInput
                v-model="state.first_name"
                label="Имя"
                autocomplete="given-name"
                required
            /></UFormField>
            <UFormField name="last_name" :error="errors.last_name"
              ><FloatInput
                v-model="state.last_name"
                label="Фамилия"
                autocomplete="family-name"
                required
            /></UFormField>
          </div>
          <UFormField name="position" :error="errors.position"
            ><FloatInput
              v-model="state.position"
              label="Должность"
              autocomplete="organization-title"
          /></UFormField>
          <UFormField name="department" :error="errors.department"
            ><FloatInput v-model="state.department" label="Подразделение"
          /></UFormField>
          <UAlert v-if="failure" color="error" :title="failure" />
          <UButton type="submit" size="xl" block :loading="busy">Сохранить изменения</UButton>
        </UForm></template
      ></UModal
    >
  </template>
</template>
