<script setup lang="ts">
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription, DialogFooter, DialogClose } from '@/components/ui/dialog';
import { Button } from '@/components/ui/button';
import { Contact } from '@/types/contact';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import ContactController from '@/actions/App/Http/Controllers/ContactController';
import { Form } from '@inertiajs/vue3';

const props = defineProps<{ contact: Contact | null }>()
const open = defineModel<boolean>('open', { default: false })
</script>

<template>
  <Dialog v-model:open="open">
    <DialogContent>
      <DialogHeader>
        <DialogTitle>Edit Contact</DialogTitle>
        <DialogDescription>Edit detail of contact</DialogDescription>
      </DialogHeader>

      <Form 
        v-if="contact"
        :key="contact.id"
        class="space-y-6 mt-3"
        v-bind="ContactController.update.form({ contactId: contact.id })"
        v-slot="{ errors, processing }"
        @success="open = false"
      >
        <div class="grid gap-2">
          <Label for="first_name">First Name <span class="text-destructive">*</span></Label>
          <Input id="first_name" name="first_name" :default-value="contact.first_name" class="mt-1 block w-full" />
          <p v-if="errors.first_name" class="text-sm text-destructive">{{ errors.first_name }}</p>
        </div>
        <div class="grid gap-2">
          <Label for="last_name">Last Name</Label>
          <Input id="last_name" name="last_name" :default-value="contact.last_name ?? ''" class="mt-1 block w-full" />
          <p v-if="errors.last_name" class="text-sm text-destructive">{{ errors.last_name }}</p>
        </div>
        <div class="grid gap-2">
          <Label for="email">Email</Label>
          <Input id="email" name="email" :default-value="contact.email ?? ''" class="mt-1 block w-full" />
          <p v-if="errors.email" class="text-sm text-destructive">{{ errors.email }}</p>
        </div>
        <div class="grid gap-2">
          <Label for="phone">Phone</Label>
          <Input id="phone" name="phone" :default-value="contact.phone ?? ''" class="mt-1 block w-full" />
          <p v-if="errors.phone" class="text-sm text-destructive">{{ errors.phone }}</p>
        </div>

        <div v-if="errors.form" class="rounded-lg border p-3 text-sm border-red-200 bg-red-50 text-red-800 dark:border-red-800 dark:bg-red-950 dark:text-red-200">
          <div class="flex items-center gap-2">
            <span>{{ errors.form }}</span>
          </div>
        </div>

        <DialogFooter>
          <DialogClose as-child>
            <Button type="button" variant="secondary">Cancel</Button>
          </DialogClose>
          <Button type="submit" :disabled="processing">
            {{ processing ? 'Saving...' : 'Save' }}
          </Button>
        </DialogFooter>
      </Form>
    </DialogContent>
  </Dialog> 
</template>