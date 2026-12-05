<script setup lang="ts">
import { Contact } from '@/types/contact';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from '../ui/dialog';
import { Card, CardContent } from '@/components/ui/card';
import AddressAdd from './AddressAdd.vue';
import { ref, watch } from 'vue';
import { Address } from '@/types/address';
import { EllipsisVertical, Globe, MapPin } from '@lucide/vue';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '../ui/dropdown-menu';
import { Button } from '../ui/button';
import AddressEdit from './AddressEdit.vue';
import AddressDelete from './AddressDelete.vue';

const props = defineProps<{ contact: Contact | null }>()
const open = defineModel<boolean>('open', { default: false })

const fullName = (c: Pick<Contact, 'first_name' | 'last_name'>) =>
  [c.first_name, c.last_name].filter(Boolean).join(' ')

const addresses = ref<Address[]>([])

async function getAddresses() {
  addresses.value = await (await fetch(`/contacts/${props.contact!.id}/addresses`)).json()
}

watch(
  () => [open.value, props.contact?.id] as const,
  ([isOpen]) => {
    if (isOpen) getAddresses()
    else addresses.value = []
  }
)

const selectedAddress = ref<Address | null>(null)
const openEdit = ref(false)
const openDelete = ref(false)

function onEdit(address: Address)
{
  selectedAddress.value = address
  openEdit.value = true
}

function onDelete(address: Address)
{
  selectedAddress.value = address
  openDelete.value = true
}
</script>

<template>
  <Dialog v-model:open="open">
    <DialogContent class="sm:max-w-2xl">
      <DialogHeader>
        <DialogTitle>Address</DialogTitle>
        <DialogDescription>List of addresses in "{{ contact ? fullName(contact) : '' }}"</DialogDescription>
      </DialogHeader>

      <div class="flex justify-start">
        <AddressAdd :contact="contact" @saved="getAddresses" />
      </div>

      <Card v-for="address in addresses" :key="address.id" class="py-4">
        <CardContent class="px-4">
          <div class="flex items-start justify-between gap-3">
            <div class="flex min-w-0 gap-3">
              <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <MapPin class="size-5" />
              </div>

              <div class="min-w-0 space-y-1">
                <p class="truncate font-medium">
                  {{ address.city }}, {{ address.province }}
                </p>
                <p v-if="address.street" class="truncate text-sm text-muted-foreground">
                  St. {{ address.street }}
                </p>
                <p class="flex items-center gap-1.5 text-sm text-muted-foreground">
                  <Globe class="size-4 shrink-0" />
                  <span class="truncate">
                    {{ [address.country, address.postal_code].filter(Boolean).join(' · ') }}
                  </span>
                </p>
              </div>
            </div>

            <DropdownMenu>
              <DropdownMenuTrigger as-child>
                <Button variant="ghost" size="icon" class="size-8 shrink-0" aria-label="Actions">
                  <EllipsisVertical class="size-4" />
                </Button>
              </DropdownMenuTrigger>
              <DropdownMenuContent side="left" align="start">
                <DropdownMenuItem @select="onEdit(address)">Edit</DropdownMenuItem>
                <DropdownMenuItem @select="onDelete(address)" class="text-destructive focus:text-destructive">
                  Delete
                </DropdownMenuItem>
              </DropdownMenuContent>
            </DropdownMenu>
          </div>
        </CardContent>
      </Card>

      <AddressEdit v-model:open="openEdit" :contact-id="contact!.id" :address="selectedAddress" @saved="getAddresses" />
      <AddressDelete v-model:open="openDelete" :contact-id="contact!.id" :address="selectedAddress" @saved="getAddresses" />
    </DialogContent>
  </Dialog>
</template>