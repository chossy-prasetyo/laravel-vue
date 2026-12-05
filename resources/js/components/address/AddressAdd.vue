<script setup lang="ts">
import { Contact } from '@/types/contact';
import { Dialog, DialogClose, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle, DialogTrigger } from '../ui/dialog';
import { Button } from '../ui/button';
import { Form } from '@inertiajs/vue3';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import AddressController from '@/actions/App/Http/Controllers/AddressController';
import { ref } from 'vue';

const props = defineProps<{ contact: Contact | null }>()
const open = ref(false)
const emit = defineEmits<{ saved: [] }>()

function onSuccess()
{
  open.value = false
  emit('saved')
}
</script>

<template>
  <Dialog v-model:open="open">
    <DialogTrigger as-child>
      <Button>Add Address</Button>
    </DialogTrigger>

    <DialogContent>
      <DialogHeader>
        <DialogTitle>New Address</DialogTitle>
        <DialogDescription>Add new address to a contact</DialogDescription>
      </DialogHeader>

      <Form
        class="space-y-6 mt-3"
        v-bind="AddressController.store.form({ contactId: contact!.id })"
        v-slot="{ errors, processing }"
        @success="onSuccess"
      >
        <div class="grid gap-2">
          <Label for="street">Street</Label>
          <Input id="street" name="street" class="mt-1 block w-full" />
          <p v-if="errors.street" class="text-sm text-destructive">{{ errors.street }}</p>
        </div>
        <div class="grid gap-2">
          <Label for="city">City <span class="text-destructive">*</span></Label>
          <Input id="city" name="city" class="mt-1 block w-full" />
          <p v-if="errors.city" class="text-sm text-destructive">{{ errors.city }}</p>
        </div>
        <div class="grid gap-2">
          <Label for="province">Province <span class="text-destructive">*</span></Label>
          <Input id="province" name="province" class="mt-1 block w-full" />
          <p v-if="errors.province" class="text-sm text-destructive">{{ errors.province }}</p>
        </div>
        <div class="grid gap-2">
          <Label for="country">Country <span class="text-destructive">*</span></Label>
          <Input id="country" name="country" class="mt-1 block w-full" />
          <p v-if="errors.country" class="text-sm text-destructive">{{ errors.country }}</p>
        </div>
        <div class="grid gap-2">
          <Label for="postal_code">Postal Code</Label>
          <Input id="postal_code" name="postal_code" class="mt-1 block w-full" />
          <p v-if="errors.postal_code" class="text-sm text-destructive">{{ errors.postal_code }}</p>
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
            {{ processing ? 'Saving...' : 'Submit' }}
          </Button>
        </DialogFooter>
      </Form>
    </DialogContent>
  </Dialog>
</template>