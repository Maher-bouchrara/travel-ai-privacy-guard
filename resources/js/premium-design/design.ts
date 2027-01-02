import { useStorage } from '@vueuse/core';
import type { DefineComponent } from 'vue';

// the premium pages: same names as the normal pages
const pages = import.meta.glob<DefineComponent>('./pages/**/*.vue');

// remembered by the browser
export const premium = useStorage('premium-design', false);
export const theme = useStorage<'dark' | 'light'>('premium-theme', 'dark');

// the premium version of a page, or undefined (then the normal page is used)
export const findPremium = (name: string) => pages[`./pages/${name}.vue`];
