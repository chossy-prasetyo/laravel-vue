<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Contact, Paginated } from '@/types/contact';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { BookUser, EllipsisVertical, SquarePen } from '@lucide/vue';
import { Pagination, PaginationContent, PaginationEllipsis, PaginationFirst, PaginationItem, PaginationLast, PaginationNext, PaginationPrevious } from '@/components/ui/pagination';
import ContactAdd from '@/components/contact/ContactAdd.vue';
import ContactEdit from '@/components/contact/ContactEdit.vue';
import ContactDelete from '@/components/contact/ContactDelete.vue';
import Address from '@/components/address/Address.vue';

defineOptions({
  layout: {
    breadcrumbs: [
      {
        title: 'Contact',
        href: '/contact'
      }
    ]
  }
})


// const page = usePage()
// const auth = page.props.auth
// console.info(auth)

const props = defineProps<{ contacts: Paginated<Contact> }>()
const fullName = (c: Contact) => [c.first_name, c.last_name].filter(Boolean).join(' ')

function goToPage(page: number)
{
  router.get('/contacts', { page }, {
    preserveScroll: true,
    preserveState: true,
    only: ['contacts']
  })
}

const selectedContact = ref<Contact | null>(null)
const editOpen = ref(false)
const deleteOpen = ref(false)
const addressOpen = ref(false)

function onEdit(contact: Contact)
{
  selectedContact.value = contact
  editOpen.value = true
}

function onDelete(contact: Contact)
{
  selectedContact.value = contact
  deleteOpen.value = true
}

function showAddress(contact: Contact)
{
  selectedContact.value = contact
  addressOpen.value = true
}
</script>

<template>
  <Head title="Contact" />
  <div class="p-4">
    <ContactAdd />
    
    <Table>
      <TableHeader>
        <TableRow>
          <TableHead>#</TableHead>
          <TableHead>Name</TableHead>
          <TableHead>Email</TableHead>
          <TableHead>Phone</TableHead>
          <TableHead></TableHead>
        </TableRow>
      </TableHeader>

      <TableBody>
        <TableRow v-if="!props.contacts.data.length">
          <TableCell colspan="5" class="h-24 text-center text-muted-foreground">No contacts yet</TableCell>
        </TableRow>

        <TableRow v-for="(contact, index) in props.contacts.data" :key="contact.id">
          <TableCell>{{ (props.contacts.from ?? 1) + index }}</TableCell>
          <TableCell>{{ fullName(contact) }}</TableCell>
          <TableCell>{{ contact.email }}</TableCell>
          <TableCell>{{ contact.phone }}</TableCell>
          <TableCell>
            <DropdownMenu>
              <DropdownMenuTrigger as-child>
                <Button variant="ghost" size="icon" aria-label="Open actions">
                  <EllipsisVertical class="size-4" />
                </Button>
              </DropdownMenuTrigger>

              <DropdownMenuContent align="end">
                <DropdownMenuItem @select="onEdit(contact)">
                  <SquarePen class="size-4" /> Edit
                </DropdownMenuItem>
                <DropdownMenuItem @select="showAddress(contact)">
                  <BookUser class="size-4" /> Address
                </DropdownMenuItem>
                <DropdownMenuItem variant="destructive" @select="onDelete(contact)">
                  <SquarePen class="size-4" /> Delete
                </DropdownMenuItem>
              </DropdownMenuContent>
            </DropdownMenu>
          </TableCell>
        </TableRow>
      </TableBody>
    </Table>



    <div class="flex items-center justify-between pt-4">
      <p class="text-sm text-muted-foreground">
        Total {{ props.contacts.from ?? 0 }}-{{ props.contacts.to ?? 0 }} of {{ props.contacts.total }} contact(s)
      </p>

      <Pagination
        v-if="props.contacts.last_page > 1"
        :total="props.contacts.total"
        :items-per-page="props.contacts.per_page"
        :page="props.contacts.current_page"
        :sibling-count="1"
        show-edges
        class="mx-0 w-auto"
        @update:page="goToPage"
      >
        <PaginationContent v-slot="{ items: pages }" class="gap-1">
          <PaginationFirst />
          <PaginationPrevious />

          <template v-for="(item, i) in pages" :key="i">
            <PaginationItem
              v-if="item.type === 'page'"
              :value="item.value"
              :is-active="item.value === props.contacts.current_page"
            >
              {{ item.value }}
            </PaginationItem>
            <PaginationEllipsis v-else :index="i" />
          </template>

          <PaginationNext />
          <PaginationLast />
        </PaginationContent>
      </Pagination>
    </div>

    <ContactEdit v-model:open="editOpen" :contact="selectedContact" />
    <Address v-model:open="addressOpen" :contact="selectedContact" />
    <ContactDelete v-model:open="deleteOpen" :contact="selectedContact" />
  </div>
</template>