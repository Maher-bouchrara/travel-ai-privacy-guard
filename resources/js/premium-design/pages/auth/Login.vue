<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import AuthLayout from '../../AuthLayout.vue';

// the same data and the same form as the normal page
defineProps<{ status?: string; canResetPassword: boolean }>();

const form = useForm({ email: '', password: '', remember: false });
const submit = () => form.post(route('login'), { onFinish: () => form.reset('password') });
</script>

<template>
    <AuthLayout title="Log in">
        <p v-if="status" role="status">{{ status }}</p>

        <form class="fields" @submit.prevent="submit">
            <label>
                Email address
                <input v-model="form.email" type="email" required autofocus autocomplete="email" placeholder="email@example.com" />
                <span v-if="form.errors.email" class="error" role="alert">{{ form.errors.email }}</span>
            </label>
            <label>
                Password
                <input v-model="form.password" type="password" required autocomplete="current-password" />
                <span v-if="form.errors.password" class="error" role="alert">{{ form.errors.password }}</span>
            </label>
            <div class="row">
                <label class="check"><input v-model="form.remember" type="checkbox" /> Remember me</label>
                <Link v-if="canResetPassword" :href="route('password.request')">Forgot password?</Link>
            </div>
            <button type="submit" class="gold" :disabled="form.processing">Log in</button>
        </form>

        <p class="other">Don't have an account? <Link :href="route('register')">Sign up</Link></p>
    </AuthLayout>
</template>
