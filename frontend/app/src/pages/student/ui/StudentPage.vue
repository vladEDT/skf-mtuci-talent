<script setup lang="ts">
import { SkillList } from '@/entities/student';
import { ResumeActions } from '@/features/resume';

import { useStudentPage } from '../composables/useStudentPage';

const { session, fromList, id, request, matched, experience, skills } = useStudentPage();
const { data: s, status } = await request;
</script>
<template>
  <NuxtLink
    v-if="session.staff"
    class="back line"
    :to="fromList ? '/shortlists?list=' + fromList : '/'"
    ><UIcon name="i-lucide-arrow-left" />{{
      fromList ? 'К подборке' : 'К результатам поиска'
    }}</NuxtLink
  >
  <template v-if="s">
    <section class="hero profile">
      <small>{{ session.staff ? 'ПРОФИЛЬ СТУДЕНТА' : 'МОЙ ПРОФИЛЬ' }}</small>
      <div class="between line">
        <h1>{{ s.name }}</h1>
        <NuxtLink v-if="!session.staff" class="btn white" :to="'/students/' + id + '/edit'"
          ><UIcon name="i-lucide-pencil" />Редактировать</NuxtLink
        >
      </div>
      <p>{{ s.program }} · {{ s.course }} курс · {{ s.study_group }}</p>
      <div v-if="matched.length" class="quick line">
        <UIcon name="i-lucide-check" />Совпали навыки
        <span v-for="tag in matched" :key="tag">{{ tag }}</span>
      </div>
    </section>
    <div class="columns">
      <div class="stack">
        <section class="panel">
          <h2>Навыки и инструменты</h2>
          <SkillList :items="skills" :highlight="s.skills" />
          <p v-if="s.interests">Интересы — {{ s.interests }}</p>
        </section>
        <section class="panel">
          <h2>Опыт работы и проекты</h2>
          <p v-if="s.experience_months != null">Опыт · {{ s.experience_months }} мес.</p>
          <div v-for="(block, i) in experience" :key="i" class="project">
            <strong>{{ block.title }}</strong>
            <p>{{ block.description }}</p>
          </div>
          <p v-if="!s.experience">Нет записей</p>
        </section>
        <section class="panel">
          <h2>Достижения</h2>
          <div v-if="s.hackathon || s.contest" class="tags">
            <span v-if="s.hackathon" class="hit">Хакатоны</span
            ><span v-if="s.contest" class="hit">Конкурсы</span>
          </div>
          <p>{{ s.achievements || 'Нет записей' }}</p>
        </section>
      </div>
      <aside class="stack">
        <section class="panel">
          <h2>Резюме</h2>
          <template v-if="s.resume_url">
            <div class="file line">
              <UIcon name="i-lucide-file-text" />Резюме_{{ s.name.split(' ')[0] }}.pdf
            </div>
            <ResumeActions :id="s.id" :allowed="s.download_allowed" />
            <p class="line">
              <UIcon :name="s.download_allowed ? 'i-lucide-check' : 'i-lucide-lock'" />{{
                s.download_allowed ? 'Студент разрешил скачивание' : 'Только просмотр'
              }}
            </p></template
          >
          <p v-else>Файл не загружен</p>
        </section>
        <section class="panel">
          <h2>Обучение</h2>
          <p class="between line">
            Направление <strong>{{ s.program }}</strong>
          </p>
          <p class="between line">
            Курс <strong>{{ s.course }} курс</strong>
          </p>
          <p class="between line">
            Группа <strong>{{ s.study_group }}</strong>
          </p>
        </section>
      </aside>
    </div>
  </template>
  <p v-else>{{ status === 'pending' ? 'Загрузка…' : 'Профиль недоступен' }}</p>
</template>
