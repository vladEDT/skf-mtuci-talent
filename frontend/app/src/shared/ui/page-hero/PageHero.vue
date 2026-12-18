<template>
  <section
    class="relative isolate overflow-hidden rounded-2xl bg-hero px-4 py-5 text-white wrap-anywhere sm:rounded-[20px] sm:px-8 sm:py-7"
  >
    <slot name="art"
      ><div
        aria-hidden="true"
        class="absolute inset-0 -z-10 bg-waves [mask-image:linear-gradient(100deg,transparent_39%,black)]"
      ></div
    ></slot>
    <slot />
  </section>
</template>
