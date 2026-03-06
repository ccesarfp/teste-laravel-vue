<template>
  <v-dialog v-model="showModal" max-width="700" persistent scrollable>
    <v-card>
      <v-card-title class="d-flex align-center justify-space-between">
        <span class="d-flex align-center">
          <v-icon color="info" class="mr-2">mdi-eye</v-icon>
          Detalhes da Venda
        </span>
        <v-btn @click="fecharModal" icon variant="text">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>
      <v-card-text v-if="vendaDetalhada">
        
        <v-row class="mb-4">
          <v-col cols="12">
            <v-card variant="outlined" class="pa-4">
              <v-card-title class="text-h6 pa-0 mb-3">
                <v-icon color="info" class="mr-2">mdi-information</v-icon>
                Informações da Venda
              </v-card-title>
              
              <v-row>
                <v-col cols="12" md="6">
                  <div class="mb-3">
                    <span class="text-caption text-grey-darken-1">ID da Venda</span>
                    <p class="font-weight-medium">#{{ vendaDetalhada.id }}</p>
                  </div>
                  <div class="mb-3">
                    <span class="text-caption text-grey-darken-1">Data</span>
                    <p class="font-weight-medium">{{ formatarData(vendaDetalhada.created_at) }}</p>
                  </div>
                </v-col>
                <v-col cols="12" md="6">
                  <div class="mb-3">
                    <span class="text-caption text-grey-darken-1">Cliente</span>
                    <p class="font-weight-medium">
                      <v-icon color="info" class="mr-1" size="small">mdi-account</v-icon>
                      {{ vendaDetalhada.cliente }}
                    </p>
                  </div>
                  <div class="mb-3">
                    <span class="text-caption text-grey-darken-1">Total da Venda</span>
                    <p class="font-weight-bold text-h6 text-info">
                      R$ {{ formatarMoeda(vendaDetalhada.total) }}
                    </p>
                  </div>
                </v-col>
              </v-row>
            </v-card>
          </v-col>
        </v-row>
        
        <v-row class="mb-4">
          <v-col cols="12">
            <v-card color="success" variant="tonal" class="pa-4">
              <div class="d-flex align-center justify-space-between">
                <div>
                  <h3 class="text-h6">Lucro da Venda</h3>
                  <p class="text-body-2">Margem de lucro obtida</p>
                </div>
                <div class="text-right">
                  <div class="text-h4 font-weight-bold text-success">
                    R$ {{ formatarMoeda(vendaDetalhada.lucro || 0) }}
                  </div>
                  <div class="text-body-2">
                    {{ vendaDetalhada.total > 0 ? ((vendaDetalhada.lucro / vendaDetalhada.total) * 100).toFixed(1) : 0 }}% margem
                  </div>
                </div>
              </div>
            </v-card>
          </v-col>
        </v-row>
        
        <v-row>
          <v-col cols="12">
            <v-card variant="outlined" class="pa-4">
              <v-card-title class="text-h6 pa-0 mb-3">
                <v-icon color="info" class="mr-2">mdi-tag</v-icon>
                Produtos Vendidos
                <v-chip color="info" small class="ml-2">
                  {{ vendaDetalhada.produtos?.length || 0 }} itens
                </v-chip>
              </v-card-title>
              <v-data-table
                :headers="headers"
                :items="vendaDetalhada.produtos || []"
                class="elevation-1"
                hide-default-footer
                disable-pagination
              >
                
                <template #item.nome="item">
                  <div class="d-flex align-center">
                    <v-icon color="info" class="mr-2" size="small">mdi-tag</v-icon>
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
                
                <template #item.custo_medio="item">
                  <span class="font-weight-medium text-grey-darken-1">
                    R$ {{ formatarMoeda(item.value || 0) }}
                  </span>
                </template>
                
                <template #item.subtotal="item">
                  <span class="font-weight-bold text-info">
                    R$ {{ formatarMoeda(item?.item?.pivot?.subtotal || 0) }}
                  </span>
                </template>
                
                <template #item.lucro_unitario="item">
                  <span class="font-weight-medium text-success">
                    R$ {{ formatarMoeda(item.value || 0) }}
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
  name: 'SaleDetailsModal',
  props: {
    modelValue: {
      type: Boolean,
      default: false
    },
    venda: {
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
        { title: 'Preço Venda', key: 'preco_unitario', sortable: false },
        { title: 'Custo Médio', key: 'custo_medio', sortable: false },
        { title: 'Subtotal', key: 'subtotal', sortable: false },
        { title: 'Lucro Unit.', key: 'lucro_unitario', sortable: false }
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
    vendaDetalhada() {
      return this.venda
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
