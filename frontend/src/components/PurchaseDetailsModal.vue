<template>
  <v-dialog v-model="showModal" max-width="700" persistent scrollable>
    <v-card>
      <v-card-title class="d-flex align-center justify-space-between">
        <span class="d-flex align-center">
          <v-icon color="success" class="mr-2">mdi-eye</v-icon>
          Detalhes da Compra
        </span>
        <v-btn @click="fecharModal" icon variant="text">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>
      <v-card-text v-if="compraDetalhada">
        
        <v-row class="mb-4">
          <v-col cols="12">
            <v-card variant="outlined" class="pa-4">
              <v-card-title class="text-h6 pa-0 mb-3">
                <v-icon color="success" class="mr-2">mdi-information</v-icon>
                Informações da Compra
              </v-card-title>
              
              <v-row>
                <v-col cols="12" md="6">
                  <div class="mb-3">
                    <span class="text-caption text-grey-darken-1">ID da Compra</span>
                    <p class="font-weight-medium">#{{ compraDetalhada.id }}</p>
                  </div>
                  <div class="mb-3">
                    <span class="text-caption text-grey-darken-1">Data</span>
                    <p class="font-weight-medium">{{ formatarData(compraDetalhada.created_at) }}</p>
                  </div>
                </v-col>
                <v-col cols="12" md="6">
                  <div class="mb-3">
                    <span class="text-caption text-grey-darken-1">Fornecedor</span>
                    <p class="font-weight-medium">
                      <v-icon color="success" class="mr-1" size="small">mdi-domain</v-icon>
                      {{ compraDetalhada.fornecedor }}
                    </p>
                  </div>
                  <div class="mb-3">
                    <span class="text-caption text-grey-darken-1">Total da Compra</span>
                    <p class="font-weight-bold text-h6 text-success">
                      R$ {{ formatarMoeda(compraDetalhada.total) }}
                    </p>
                  </div>
                </v-col>
              </v-row>
            </v-card>
          </v-col>
        </v-row>
        
        <v-row>
          <v-col cols="12">
            <v-card variant="outlined" class="pa-4">
              <v-card-title class="text-h6 pa-0 mb-3">
                <v-icon color="success" class="mr-2">mdi-tag</v-icon>
                Produtos Comprados
                <v-chip color="info" small class="ml-2">
                  {{ compraDetalhada.produtos?.length || 0 }} itens
                </v-chip>
              </v-card-title>
              <v-data-table
                :headers="headers"
                :items="compraDetalhada.produtos || []"
                class="elevation-1"
                hide-default-footer
                disable-pagination
              >
                
                <template #item.nome="item">
                  <div class="d-flex align-center">
                    <v-icon color="success" class="mr-2" size="small">mdi-tag</v-icon>
                    <span class="font-weight-medium">{{ item.value || 'Produto não encontrado' }}</span>
                  </div>
                </template>
                
                <template #item.quantidade="item">
                  <span class="font-weight-medium">{{ item?.item?.pivot?.quantidade || 0 }}</span>
                </template>
                
                <template #item.preco_unitario="item">
                  <span class="font-weight-medium">
                    R$ {{ formatarMoeda(item?.item?.pivot?.preco_unitario || 0) }}
                  </span>
                </template>
                
                <template #item.subtotal="item">
                  <span class="font-weight-bold text-success">
                    R$ {{ formatarMoeda(item?.item?.pivot?.subtotal || 0) }}
                  </span>
                </template>
              </v-data-table>
            </v-card>
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions class="pa-4">
        <v-spacer></v-spacer>
        <v-btn @click="fecharModal" color="primary">
          <v-icon left>mdi-close</v-icon>
          Fechar
        </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>
<script>
export default {
  name: 'PurchaseDetailsModal',
  props: {
    modelValue: {
      type: Boolean,
      default: false
    },
    compra: {
      type: Object,
      default: null
    }
  },
  emits: ['update:modelValue'],
  data() {
    return {
      headers: [
        { title: 'Produto', key: 'nome', sortable: false },
        { title: 'Quantidade', key: 'quantidade', sortable: false },
        { title: 'Preço Unit.', key: 'preco_unitario', sortable: false },
        { title: 'Subtotal', key: 'subtotal', sortable: false }
      ]
    }
  },
  computed: {
    showModal: {
      get() {
        return this.modelValue
      },
      set(value) {
        this.$emit('update:modelValue', value)
      }
    },
    compraDetalhada() {
      return this.compra
    }
  },
  methods: {
    fecharModal() {
      this.showModal = false
    },
    formatarMoeda(valor) {
      if (!valor || isNaN(valor)) return '0,00'
      return parseFloat(valor).toFixed(2).replace('.', ',')
    },
    formatarData(data) {
      return new Date(data).toLocaleDateString('pt-BR')
    }
  }
}
</script>
