<template>
  <div>
    
    <v-card class="mb-6" elevation="2">
      <v-card-title class="d-flex align-center">
        <v-icon color="sale" class="mr-3">mdi-cash-register</v-icon>
        Registrar Venda
      </v-card-title>
      <v-card-subtitle>
        Controle a saída de produtos e o faturamento
      </v-card-subtitle>
    </v-card>
    
    <v-card elevation="2">
      <v-card-title class="d-flex align-center justify-space-between">
        <span>
          <v-icon color="sale" class="mr-2">mdi-cash-register</v-icon>
          Histórico de Vendas
        </span>
        <div class="d-flex align-center">
          <v-chip color="info" small class="mr-2">
            {{ vendas.length }} vendas
          </v-chip>
          <v-btn
            @click="abrirModalCadastro"
            color="sale"
            elevation="2"
          >
            <v-icon left>mdi-plus</v-icon>
            Nova Venda
          </v-btn>
        </div>
      </v-card-title>
      <v-card-text>
        
        <div v-if="loading" class="text-center py-8">
          <v-progress-circular indeterminate color="sale" size="48"></v-progress-circular>
          <p class="mt-4 text-h6">Carregando vendas...</p>
        </div>
        
        <div v-else-if="vendas.length === 0" class="text-center py-8">
          <v-icon size="64" color="grey-lighten-1">mdi-cash-register-outline</v-icon>
          <p class="mt-4 text-h6 text-grey-darken-1">Nenhuma venda registrada</p>
          <p class="text-grey-darken-1">Registre sua primeira venda clicando no botão acima</p>
        </div>
        
        <v-data-table
          v-else
          :headers="headers"
          :items="vendas"
          class="elevation-1"
          no-data-text="Nenhuma venda encontrada"
        >
          
          <template #item.created_at="item">
            <span class="font-weight-medium">
              {{ formatarData(item.value) }}
            </span>
          </template>
          
          <template #item.cliente="item">
            <div class="d-flex align-center">
              <v-icon color="sale" class="mr-2" size="small">mdi-account</v-icon>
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
          
          <template #item.lucro="item">
            <span class="font-weight-medium text-success">
              R$ {{ formatarMoeda(item.value || 0) }}
            </span>
          </template>
          
          <template #item.actions="item">
            <v-btn
              @click="verDetalhes(item, 'venda')"
              color="sale"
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
    
    <v-dialog v-model="showModal" max-width="900" persistent scrollable>
      <v-card>
        <v-card-title class="d-flex align-center justify-space-between">
          <span class="d-flex align-center">
            <v-icon color="sale" class="mr-2">mdi-plus-circle</v-icon>
            Nova Venda
          </span>
          <v-btn @click="fecharModal" icon variant="text">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-card-text>
          <v-form @submit.prevent="salvarVenda" ref="form">
            
            <v-row class="mb-4">
              <v-col cols="12">
                <v-text-field
                  v-model="venda.cliente"
                  label="Cliente"
                  required
                  :rules="[v => !!v || 'Cliente é obrigatório']"
                  prepend-inner-icon="mdi-account"
                  variant="outlined"
                  autofocus
                ></v-text-field>
              </v-col>
            </v-row>
            
            <v-row class="mb-4">
              <v-col cols="12">
                <div class="d-flex align-center justify-space-between mb-3">
                  <h3 class="text-h6">Produtos da Venda</h3>
                  <v-btn
                    @click="adicionarProduto"
                    color="sale"
                    variant="outlined"
                    prepend-icon="mdi-plus"
                  >
                    Adicionar Produto
                  </v-btn>
                </div>
                
                <div v-if="venda.produtos.length === 0" class="text-center py-8">
                  <v-icon size="48" color="grey-lighten-1">mdi-cash-register-outline</v-icon>
                  <p class="mt-2 text-h6 text-grey-darken-1">Nenhum produto adicionado</p>
                  <p class="text-grey-darken-1">Adicione produtos para registrar a venda</p>
                </div>
                
                <div v-else class="space-y-4">
                  <v-card
                    v-for="(produto, index) in venda.produtos"
                    :key="index"
                    variant="outlined"
                    class="pa-4"
                  >
                    <v-card-title class="d-flex align-center justify-space-between pa-0 mb-3">
                      <div class="d-flex align-center">
                        <v-icon color="sale" class="mr-2">mdi-tag</v-icon>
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
                          @update:model-value="atualizarInfoProduto(index)"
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
                <v-card color="sale" variant="tonal" class="pa-4">
                  <div class="d-flex align-center justify-space-between">
                    <div>
                      <h3 class="text-h6">Resumo da Venda</h3>
                      <p class="text-body-2">Valores totais da operação</p>
                    </div>
                    <div class="text-right">
                      <div class="text-h4 font-weight-bold">
                        R$ {{ formatarMoeda(calcularTotal()) }}
                      </div>
                      <div class="text-body-2 text-success">
                        Lucro: R$ {{ formatarMoeda(this.calcularLucroTotal()) }}
                      </div>
                      <div class="text-body-2">
                        {{ venda.produtos.length }} produto(s)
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
            @click="salvarVenda"
            color="sale"
            :loading="loading"
            :disabled="venda.produtos.length === 0"
          >
            <v-icon left>mdi-content-save</v-icon>
            Registrar Venda
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
    
    <SaleDetailsModal
      v-model="showDetailsModal"
      :venda="vendaDetalhada"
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
import { vendasApi, produtosApi } from '@/services/api.js'
import SaleDetailsModal from '@/components/SaleDetailsModal.vue'
export default {
  name: 'VendasView',
  components: {
    SaleDetailsModal
  },
  data() {
    return {
      venda: {
        cliente: '',
        produtos: []
      },
      produtos: [],
      produtosDisponiveis: [],
      vendas: [],
      loading: false,
      mensagem: null,
      showAlert: false,
      showModal: false,
      showDetailsModal: false,
      vendaDetalhada: null,
      headers: [
        { title: 'Data', key: 'created_at', sortable: true },
        { title: 'Cliente', key: 'cliente', sortable: true },
        { title: 'Produtos', key: 'produtos', sortable: false },
        { title: 'Total', key: 'total', sortable: true },
        { title: 'Lucro', key: 'lucro', sortable: true },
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
      this.carregarVendas()
    ])
  },
  methods: {
    async carregarProdutos() {
      try {
        const response = await produtosApi.listar()
        this.produtos = response.data
        this.produtosDisponiveis = response.data.filter(p => p.estoque > 0)
      } catch (error) {
        this.mostrarMensagem('Erro ao carregar produtos: ' + error.message, 'erro')
      }
    },
    async carregarVendas() {
      this.loading = true
      try {
        const response = await vendasApi.listar()
        this.vendas = response.data
      } catch (error) {
        this.mostrarMensagem('Erro ao carregar vendas: ' + error.message, 'erro')
      } finally {
        this.loading = false
      }
    },
    adicionarProduto() {
      this.venda.produtos.push({
        id: '',
        quantidade: 1,
        preco_unitario: '',
        subtotal: 0,
        custo_medio: 0
      })
    },
    removerProduto(index) {
      this.venda.produtos.splice(index, 1)
      this.calcularTotal()
    },
    atualizarInfoProduto(index) {
      const produto = this.produtos.find(p => p.id === this.venda.produtos[index].id)
      if (produto) {
        this.venda.produtos[index].preco_unitario = produto.preco_venda || 0
        this.venda.produtos[index].custo_medio = produto.custo_medio || 0
        this.calcularSubtotal(index)
      }
    },
    calcularSubtotal(index) {
      const produto = this.venda.produtos[index]
      produto.subtotal = (produto.quantidade || 0) * (produto.preco_unitario || 0)
    },
    calcularTotal() {
      return this.venda.produtos.reduce((total, produto) => {
        return total + (produto.subtotal || 0)
      }, 0)
    },
    calcularLucro() {
      return this.venda.produtos.reduce((total, produto) => {
        const precoVenda = produto.preco_unitario || 0
        const custoMedio = produto.custo_medio || 0
        const quantidade = produto.quantidade || 0
        const lucroUnitario = precoVenda - custoMedio
        return total + (lucroUnitario * quantidade)
      }, 0)
    },
    calcularLucroTotal() {
      return this.calcularLucro()
    },
    calcularMargemLucro() {
      const total = this.calcularTotal()
      const lucro = this.calcularLucro()
      if (total === 0) return 0
      return ((lucro / total) * 100).toFixed(1)
    },
    getEstoqueDisponivel(index) {
      const produtoId = this.venda.produtos[index].id
      const produto = this.produtos.find(p => p.id === produtoId)
      return produto ? produto.estoque : 0
    },
    temEstoqueSuficiente() {
      return this.venda.produtos.every(produto => {
        const estoqueDisponivel = this.getEstoqueDisponivel(
          this.venda.produtos.indexOf(produto)
        )
        return produto.quantidade <= estoqueDisponivel
      })
    },
    async salvarVenda() {
      if (!this.$refs.form?.validate()) return
      try {
        await vendasApi.criar(this.venda)
        this.mostrarMensagem('Venda registrada com sucesso!', 'sucesso')
        this.fecharModal()
        await Promise.all([
          this.carregarVendas(),
          this.carregarProdutos()
        ])
      } catch (error) {
        const erro = error.response?.data?.message || error.message
        this.mostrarMensagem('Erro ao registrar venda: ' + erro, 'erro')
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
      this.venda = {
        cliente: '',
        produtos: []
      }
      if (this.$refs.form) {
        this.$refs.form.resetValidation()
      }
    },
    verDetalhes(item, tipo) {
      
      const venda = item.raw || item.item || item
      
      this.vendaDetalhada = {
        ...venda,
        produtos: (venda.produtos || []).map(produto => {
          const produtoInfo = this.produtos.find(p => p.id === produto.id)
          const precoVenda = produto.pivot?.preco_unitario || 0
          const custoMedio = produto.custo_medio || produtoInfo?.custo_medio || 0
          const quantidade = produto.pivot?.quantidade || 0
          const subtotal = produto.subtotal || (precoVenda * quantidade)
          const lucroUnitario = precoVenda - custoMedio
          return {
            ...produto, 
            nome: produtoInfo?.nome || 'Produto não encontrado',
            custo_medio: custoMedio,
            lucro_unitario: lucroUnitario,
            subtotal: subtotal
          }
        })
      }
      this.showDetailsModal = true
    },
    fecharModalDetalhes() {
      this.showDetailsModal = false
      this.vendaDetalhada = null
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
