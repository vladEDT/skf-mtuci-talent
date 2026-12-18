FROM node:24.15.0-bookworm-slim AS test
WORKDIR /app
ENV NUXT_TELEMETRY_DISABLED=1 STORYBOOK_DISABLE_TELEMETRY=1
COPY package.json pnpm-lock.yaml pnpm-workspace.yaml ./
RUN corepack pnpm install --frozen-lockfile --ignore-scripts
COPY . .
RUN corepack pnpm rebuild --pending && npm run postinstall

FROM test AS build
ENV NUXT_PUBLIC_ADMIN_URL=/admin
RUN corepack pnpm exec nuxt generate && test -s .output/public/index.html

FROM caddy:2-alpine@sha256:003a97808e781aa9f7e75cc2f43d34d461099031faf5e20faefb9f61126836f0 AS production
COPY docker/Caddyfile /etc/caddy/Caddyfile
COPY --from=build /app/.output/public/ /srv/
