<script setup lang="ts">
import { Contact } from '@/types/contact';
import { Dialog, DialogClose, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '../ui/dialog';
import { Button } from '../ui/button';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import ContactController from '@/actions/App/Http/Controllers/ContactController';

const props = defineProps<{ contact: Contact | null }>()
const open = defineModel<boolean>('open', { default: false })

const fullName = (c: Pick<Contact, 'first_name' | 'last_name'>) =>
  [c.first_name, c.last_name].filter(Boolean).join(' ')

const processing = ref(false)
const error = ref<string | null>(null)

function onDelete()
{
  router.delete(ContactController.delete.url(props.contact!.id),
    {
      preserveScroll: true,
      onStart: () => {
        processing.value = true
      },
      onSuccess: () => {
        open.value = false
        error.value = null
      },
      onError: (errors) => {
        error.value = errors.form ?? 'Failed to delete contact'
      },
      onFinish: () => {
        processing.value = false
      }
    }
  )
}
</script>

<template>
  <Dialog v-model:open="open">
    <DialogContent>
      <DialogHeader>
        <DialogTitle>Delete Contact</DialogTitle>
        <DialogDescription>Delete "{{ contact ? fullName(contact) : '' }}" and all addresses in it ?</DialogDescription>
      </DialogHeader>

      <div v-if="error" class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800 dark:border-red-800 dark:bg-red-950 dark:text-red-200">
        {{ error }}
      </div>

      <DialogFooter>
        <DialogClose as-child>
          <Button type="button" variant="secondary">Cancel</Button>
        </DialogClose>
        <Button type="button" variant="destructive" :disabled="processing" @click="onDelete">
          {{ processing ? 'Deleting...' : 'Delete' }}
        </Button>
      </DialogFooter>
    </DialogContent>
  </Dialog>
</template>