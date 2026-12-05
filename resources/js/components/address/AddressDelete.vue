<script setup lang="ts">
import { Dialog, DialogClose, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '../ui/dialog';
import { Button } from '../ui/button';
import { Address } from '@/types/address';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AddressController from '@/actions/App/Http/Controllers/AddressController';

const props = defineProps<{ contactId: number | undefined, address: Address | null }>()
const open = defineModel<boolean>('open', { default: false })
const emit = defineEmits<{ saved: [] }>()

const processing = ref(false)
const error = ref<string | null>(null)

function onDelete()
{
  router.delete(AddressController.delete.url({ contactId: props.contactId!, addressId: props.address!.id }),
    {
      preserveScroll: true,
      onStart: () => {
        processing.value = true
      },
      onSuccess: () => {
        open.value = false
        error.value = null
        emit('saved')
      },
      onError: (errors) => {
        error.value = errors.form ?? 'Failed to delete address'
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
        <DialogTitle>Delete Address</DialogTitle>
        <DialogDescription>Delete address "{{ address!.city }}" ?</DialogDescription>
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