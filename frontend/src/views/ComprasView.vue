<template>
  <div>
    
    <v-card class="mb-6" elevation="2">
      <v-card-title class="d-flex align-center">
        <v-icon color="purchase" class="mr-3">mdi-cart</v-icon>
        Registrar Compra
      </v-card-title>
      <v-card-subtitle>
        Controle a entrada de produtos no estoque
      </v-card-subtitle>
    </v-card>
    
    <v-card elevation="2">
      <v-card-title class="d-flex align-center justify-space-between">
        <span>
          <v-icon color="purchase" class="mr-2">mdi-cart</v-icon>
          Histórico de Compras
        </span>
        <div class="d-flex align-center">
          <v-chip color="info" small class="mr-2">
            {{ compras.length }} compras
          </v-chip>
          <v-btn
            @click="abrirModalCadastro"
            color="purchase"
            elevation="2"
          >
            <v-icon left>mdi-plus</v-icon>
            Nova Compra
          </v-btn>
        </div>
      </v-card-title>
      <v-card-text>
        
        <div v-if="loading" class="text-center py-8">
          <v-progress-circular indeterminate color="purchase" size="48"></v-progress-circular>
          <p class="mt-4 text-h6">Carregando compras...</p>
        </div>
        
        <div v-else-if="compras.length === 0" class="text-center py-8">
          <v-icon size="64" color="grey-lighten-1">mdi-cart-outline</v-icon>
          <p class="mt-4 text-h6 text-grey-darken-1">Nenhuma compra registrada</p>
          <p class="text-grey-darken-1">Registre sua primeira compra clicando no botão acima</p>
        </div>
        
        <v-data-table
          v-else
          :headers="headers"
          :items="compras"
          class="elevation-1"
          no-data-text="Nenhuma compra encontrada"
        >
          
          <template #item.created_at="item">
            <span class="font-weight-medium">
              {{ formatarData(item.value) }}
            </span>
          </template>
          
          <template #item.fornecedor="item">
            <div class="d-flex align-center">
              <v-icon color="purchase" class="mr-2" size="small">mdi-domain</v-icon>
              {{ item.value }}
            </div>
          </template>
          
          <template #item.produtos="item">
            <span class="font-weight-medium">
              {{ item.value?.length || 0 }} itens
            </span>
          </template>
          
          <template #item.total="item">
            <span class="font-weight-medium">
              R$ {{ formatarMoeda(item.value) }}
            </span>
          </template>
          
          <template #item.actions="item">
            <v-btn
              @click="verDetalhes(item.item, 'compra')"
              color="purchase"
              icon
              variant="text"
            >
              <v-icon>mdi-eye</v-icon>
              <v-tooltip activator="parent" location="top">Ver detalhes</v-tooltip>
            </v-btn>
          </template>
        </v-data-table>
      </v-card-text>
    </v-card>
    
    <v-dialog v-model="showModal" max-width="800" persistent scrollable>
      <v-card>
        <v-card-title class="d-flex align-center justify-space-between">
          <span class="d-flex align-center">
            <v-icon color="purchase" class="mr-2">mdi-plus-circle</v-icon>
            Nova Compra
          </span>
          <v-btn @click="fecharModal" icon variant="text">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-card-text>
          <v-form @submit.prevent="salvarCompra" ref="form">
            
            <v-row class="mb-4">
              <v-col cols="12">
                <v-text-field
                  v-model="compra.fornecedor"
                  label="Fornecedor"
                  required
                  :rules="[v => !!v || 'Fornecedor é obrigatório']"
                  prepend-inner-icon="mdi-domain"
                  variant="outlined"
                  autofocus
                ></v-text-field>
              </v-col>
            </v-row>
            
            <v-row class="mb-4">
              <v-col cols="12">
                <div class="d-flex align-center justify-space-between mb-3">
                  <h3 class="text-h6">Produtos da Compra</h3>
                  <v-btn
                    @click="adicionarProduto"
                    color="purchase"
                    variant="outlined"
                    prepend-icon="mdi-plus"
                  >
                    Adicionar Produto
                  </v-btn>
                </div>
                
                <div v-if="compra.produtos.length === 0" class="text-center py-8">
                  <v-icon size="48" color="grey-lighten-1">mdi-cart-outline</v-icon>
                  <p class="mt-2 text-h6 text-grey-darken-1">Nenhum produto adicionado</p>
                  <p class="text-grey-darken-1">Adicione produtos para registrar a compra</p>
                </div>
                
                <div v-else class="space-y-4">
                  <v-card
                    v-for="(produto, index) in compra.produtos"
                    :key="index"
                    variant="outlined"
                    class="pa-4"
                  >
                    <v-card-title class="d-flex align-center justify-space-between pa-0 mb-3">
                      <div class="d-flex align-center">
                        <v-icon color="purchase" class="mr-2">mdi-tag</v-icon>
                        Produto {{ index + 1 }}
                      </div>
                      <v-btn
                        @click="removerProduto(index)"
                        color="error"
                        icon
                        variant="text"
                        size="small"
                      >
                        <v-icon>mdi-close</v-icon>
                      </v-btn>
                    </v-card-title>
                    <v-row>
                      <v-col cols="12" md="3">
                        <v-select
                          :items="produtosDisponiveis"
                          item-title="nome"
                          item-value="id"
                          v-model="produto.id"
                          label="Produto"
                          required
                          :rules="[v => !!v || 'Produto é obrigatório']"
                          @update:model-value="atualizarPrecoSugerido(index)"
                          variant="outlined"
                        ></v-select>
                      </v-col>
                      <v-col cols="12" md="3">
                        <v-text-field
                          v-model.number="produto.quantidade"
                          label="Quantidade"
                          type="number"
                          min="1"
                          required
                          :rules="[v => !!v || 'Quantidade é obrigatória', v => v > 0 || 'Quantidade deve ser maior que 0']"
                          @update:model-value="calcularSubtotal(index)"
                          variant="outlined"
                        ></v-text-field>
                      </v-col>
                      <v-col cols="12" md="3">
                        <v-text-field
                          v-model.number="produto.preco_unitario"
                          label="Preço Unitário"
                          type="number"
                          step="0.01"
                          min="0.01"
                          required
                          :rules="[v => !!v || 'Preço é obrigatório', v => v > 0 || 'Preço deve ser maior que 0']"
                          @update:model-value="calcularSubtotal(index)"
                          variant="outlined"
                        >
                          <template #prepend-inner>
                            <span class="text-grey-darken-1">R$</span>
                          </template>
                        </v-text-field>
                      </v-col>
                      <v-col cols="12" md="3">
                        <v-text-field
                          :model-value="formatarMoeda(produto.subtotal || 0)"
                          label="Subtotal"
                          readonly
                          variant="outlined"
                          bg-color="grey-lighten-4"
                        >
                          <template #prepend-inner>
                            <span class="text-grey-darken-1">R$</span>
                          </template>
                        </v-text-field>
                      </v-col>
                    </v-row>
                  </v-card>
                </div>
              </v-col>
            </v-row>
            
            <v-row class="mb-4">
              <v-col cols="12">
                <v-card color="purchase" variant="tonal" class="pa-4">
                  <div class="d-flex align-center justify-space-between">
                    <div>
                      <h3 class="text-h6">Total da Compra</h3>
                      <p class="text-body-2">Valor total a ser pago</p>
                    </div>
                    <div class="text-right">
                      <div class="text-h4 font-weight-bold">
                        R$ {{ formatarMoeda(calcularTotal()) }}
                      </div>
                      <div class="text-body-2">
                        {{ compra.produtos.length }} produto(s)
                      </div>
                    </div>
                  </div>
                </v-card>
              </v-col>
            </v-row>
          </v-form>
        </v-card-text>
        <v-card-actions class="pa-4">
          <v-spacer></v-spacer>
          <v-btn @click="fecharModal" color="secondary" variant="outlined">
            <v-icon left>mdi-cancel</v-icon>
            Cancelar
          </v-btn>
          <v-btn
            @click="salvarCompra"
            color="purchase"
            :loading="loading"
            :disabled="compra.produtos.length === 0"
          >
            <v-icon left>mdi-content-save</v-icon>
            Registrar Compra
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
    
    <PurchaseDetailsModal
      v-model="showDetailsModal"
      :compra="compraDetalhada"
    />
    
    <v-snackbar
      v-model="showAlert"
      :color="mensagem?.tipo === 'sucesso' ? 'success' : 'error'"
      location="top right"
      :timeout="5000"
      elevation="4"
    >
      <div class="d-flex align-center">
        <v-icon class="mr-2">
          {{ mensagem?.tipo === 'sucesso' ? 'mdi-check-circle' : 'mdi-alert-circle' }}
        </v-icon>
        {{ mensagem?.texto }}
      </div>
      <template #actions>
        <v-btn @click="showAlert = false" icon variant="text">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </template>
    </v-snackbar>
  </div>
</template>
<script>
import { comprasApi, produtosApi } from '@/services/api.js'
import PurchaseDetailsModal from '@/components/PurchaseDetailsModal.vue'
export default {
  name: 'ComprasView',
  components: {
    PurchaseDetailsModal
  },
  data() {
    return {
      compra: {
        fornecedor: '',
        produtos: []
      },
      produtos: [],
      produtosDisponiveis: [],
      compras: [],
      loading: false,
      mensagem: null,
      showAlert: false,
      showModal: false,
      showDetailsModal: false,
      compraDetalhada: null,
      headers: [
        { title: 'Data', key: 'created_at', sortable: true },
        { title: 'Fornecedor', key: 'fornecedor', sortable: true },
        { title: 'Produtos', key: 'produtos', sortable: false },
        { title: 'Total', key: 'total', sortable: true },
        { title: 'Ações', key: 'actions', sortable: false, width: 80 }
      ]
    }
  },
  watch: {
    mensagem(newVal) {
      this.showAlert = !!newVal
    }
  },
  async mounted() {
    await Promise.all([
      this.carregarProdutos(),
      this.carregarCompras()
    ])
  },
  methods: {
    async carregarProdutos() {
      try {
        const response = await produtosApi.listar()
        this.produtos = response.data
        this.produtosDisponiveis = response.data
      } catch (error) {
        this.mostrarMensagem('Erro ao carregar produtos: ' + error.message, 'erro')
      }
    },
    async carregarCompras() {
      this.loading = true
      try {
        const response = await comprasApi.listar()
        this.compras = response.data
      } catch (error) {
        this.mostrarMensagem('Erro ao carregar compras: ' + error.message, 'erro')
      } finally {
        this.loading = false
      }
    },
    adicionarProduto() {
      this.compra.produtos.push({
        id: '',
        quantidade: 1,
        preco_unitario: '',
        subtotal: 0
      })
    },
    removerProduto(index) {
      this.compra.produtos.splice(index, 1)
      this.calcularTotal()
    },
    atualizarPrecoSugerido(index) {
      const produto = this.produtos.find(p => p.id === this.compra.produtos[index].id)
      if (produto) {
        this.compra.produtos[index].preco_unitario = produto.custo_medio || 0
        this.calcularSubtotal(index)
      }
    },
    calcularSubtotal(index) {
      const produto = this.compra.produtos[index]
      produto.subtotal = (produto.quantidade || 0) * (produto.preco_unitario || 0)
    },
    calcularTotal() {
      return this.compra.produtos.reduce((total, produto) => {
        return total + (produto.subtotal || 0)
      }, 0)
    },
    async salvarCompra() {
      if (!this.$refs.form?.validate()) return
      try {
        await comprasApi.criar(this.compra)
        this.mostrarMensagem('Compra registrada com sucesso!', 'sucesso')
        this.fecharModal()
        await Promise.all([
          this.carregarCompras(),
          this.carregarProdutos()
        ])
      } catch (error) {
        const erro = error.response?.data?.message || error.message
        this.mostrarMensagem('Erro ao registrar compra: ' + erro, 'erro')
      }
    },
    abrirModalCadastro() {
      this.limparFormulario()
      this.showModal = true
    },
    fecharModal() {
      this.showModal = false
      this.limparFormulario()
    },
    limparFormulario() {
      this.compra = {
        fornecedor: '',
        produtos: []
      }
      if (this.$refs.form) {
        this.$refs.form.resetValidation()
      }
    },
    verDetalhes(compra, tipo) {
      if (tipo === 'compra') {
        
        this.compraDetalhada = {
          ...compra,
          produtos: (compra.produtos || []).map(produto => {
            const produtoInfo = this.produtos.find(p => p.id === produto.id)
            return {
              ...produto,
              nome: produtoInfo?.nome || 'Produto não encontrado'
            }
          })
        }
        this.showDetailsModal = true
      }
    },
    fecharModalDetalhes() {
      this.showDetailsModal = false
      this.compraDetalhada = null
    },
    formatarMoeda(valor) {
      if (!valor || isNaN(valor)) return '0,00'
      return parseFloat(valor).toFixed(2).replace('.', ',')
    },
    formatarData(data) {
      return new Date(data).toLocaleDateString('pt-BR')
    },
    mostrarMensagem(texto, tipo) {
      this.mensagem = { texto, tipo }
    }
  }
}
</script>
