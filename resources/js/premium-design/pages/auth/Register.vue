<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AuthLayout from '../../AuthLayout.vue';

// the same form as the normal page
const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });
const fields = [
    { name: 'name', label: 'Name', type: 'text', fill: 'name' },
    { name: 'email', label: 'Email address', type: 'email', fill: 'email' },
    { name: 'password', label: 'Password', type: 'password', fill: 'new-password' },
    { name: 'password_confirmation', label: 'Confirm password', type: 'password', fill: 'new-password' },
] as const;

const submit = () => form.post(route('register'), { onFinish: () => form.reset('password', 'password_confirmation') });
</script>

<template>
    <AuthLayout title="Create an account">
        <form class="fields" @submit.prevent="submit">
            <label v-for="field in fields" :key="field.name">
                {{ field.label }}
                <input v-model="form[field.name]" :type="field.type" required :autofocus="field.name === 'name'" :autocomplete="field.fill" />
                <span v-if="form.errors[field.name]" class="error" role="alert">{{ form.errors[field.name] }}</span>
            </label>
            <button type="submit" class="gold" :disabled="form.processing">Create account</button>
        </form>

        <p class="other">Already have an account? <Link :href="route('login')">Log in</Link></p>
    </AuthLayout>
</template>
