<template>
  <div>
    <v-card class="mb-6" elevation="2">
      <v-card-title class="d-flex align-center">
        <v-icon color="report" class="mr-3">mdi-chart-bar</v-icon>
        Relatórios de Operações
      </v-card-title>
      <v-card-subtitle>
        Análise detalhada de compras, vendas e lucros
      </v-card-subtitle>
    </v-card>
    <v-card class="mb-6" elevation="2">
      <v-card-title class="d-flex align-center justify-space-between">
        <span>
          <v-icon color="primary" class="mr-2">mdi-filter</v-icon>
          Filtros
        </span>
        <v-btn
          @click="limparFiltros"
          color="secondary"
          variant="outlined"
          prepend-icon="mdi-refresh"
        >
          Limpar Filtros
        </v-btn>
      </v-card-title>
      <v-card-text>
        <v-row>
          <v-col cols="12" md="3">
            <v-select
              :items="tiposOperacao"
              v-model="filtros.tipo"
              label="Tipo de Operação"
              @update:model-value="aplicarFiltros"
              variant="outlined"
            ></v-select>
          </v-col>
          <v-col cols="12" md="3">
            <v-text-field
              type="date"
              v-model="filtros.data_inicio"
              label="Data Início"
              @update:model-value="aplicarFiltros"
              variant="outlined"
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="3">
            <v-text-field
              type="date"
              v-model="filtros.data_fim"
              label="Data Fim"
              @update:model-value="aplicarFiltros"
              variant="outlined"
            ></v-text-field>
          </v-col>
          <v-col cols="12" md="3">
            <v-label class="mb-2">Período Rápido</v-label>
            <div class="d-flex ga-2">
              <v-btn
                @click="setPeriodo('hoje')"
                size="small"
                variant="outlined"
              >
                Hoje
              </v-btn>
              <v-btn
                @click="setPeriodo('semana')"
                size="small"
                variant="outlined"
              >
                Semana
              </v-btn>
              <v-btn
                @click="setPeriodo('mes')"
                size="small"
                variant="outlined"
              >
                Mês
              </v-btn>
            </div>
          </v-col>
        </v-row>
      </v-card-text>
    </v-card>
    <v-row class="mb-6">
      <v-col cols="12" md="3">
        <v-card elevation="2">
          <v-card-text>
            <div class="d-flex align-center justify-space-between">
              <div>
                <p class="text-body-2 text-medium-emphasis">Total de Compras</p>
                <p class="text-h4 font-weight-bold mt-1">{{ resumo.totalCompras }}</p>
                <p class="text-success text-body-2 mt-1">R$ {{ formatarMoeda(resumo.valorCompras) }}</p>
              </div>
              <div class="bg-success-lighten-4 rounded-lg pa-3">
                <v-icon color="success" size="32">mdi-cart</v-icon>
              </div>
            </div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" md="3">
        <v-card elevation="2">
          <v-card-text>
            <div class="d-flex align-center justify-space-between">
              <div>
                <p class="text-body-2 text-medium-emphasis">Total de Vendas</p>
                <p class="text-h4 font-weight-bold mt-1">{{ resumo.totalVendas }}</p>
                <p class="text-info text-body-2 mt-1">R$ {{ formatarMoeda(resumo.valorVendas) }}</p>
              </div>
              <div class="bg-info-lighten-4 rounded-lg pa-3">
                <v-icon color="info" size="32">mdi-cash-register</v-icon>
              </div>
            </div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" md="3">
        <v-card elevation="2">
          <v-card-text>
            <div class="d-flex align-center justify-space-between">
              <div>
                <p class="text-body-2 text-medium-emphasis">Lucro Total</p>
                <p class="text-h4 font-weight-bold text-success mt-1">R$ {{ formatarMoeda(resumo.lucroTotal) }}</p>
                <p class="text-body-2 text-medium-emphasis mt-1">{{ calcularMargemLucro() }}% margem</p>
              </div>
              <div class="bg-success-lighten-4 rounded-lg pa-3">
                <v-icon color="success" size="32">mdi-trending-up</v-icon>
              </div>
            </div>
          </v-card-text>
        </v-card>
      </v-col>
      <v-col cols="12" md="3">
        <v-card elevation="2">
          <v-card-text>
            <div class="d-flex align-center justify-space-between">
              <div>
                <p class="text-body-2 text-medium-emphasis">Ticket Médio</p>
                <p class="text-h4 font-weight-bold mt-1">R$ {{ formatarMoeda(resumo.ticketMedio) }}</p>
                <p class="text-body-2 text-medium-emphasis mt-1">por venda</p>
              </div>
              <div class="bg-report-lighten-4 rounded-lg pa-3">
                <v-icon color="report" size="32">mdi-chart-bar</v-icon>
              </div>
            </div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
    
    <v-card elevation="2">
      <v-tabs
        v-model="tabAtiva"
        color="report"
      >
        <v-tab value="compras">
          <v-icon class="mr-2">mdi-cart</v-icon>
          Compras ({{ comprasFiltradas.length }})
        </v-tab>
        <v-tab value="vendas">
          <v-icon class="mr-2">mdi-cash-register</v-icon>
          Vendas ({{ vendasFiltradas.length }})
        </v-tab>
      </v-tabs>
      <v-card-text>
        <v-tabs-window v-model="tabAtiva">
          
          <v-tabs-window-item value="compras">
            
            <div v-if="loadingCompras" class="text-center py-8">
              <v-progress-circular indeterminate color="success" size="48"></v-progress-circular>
              <p class="mt-4 text-h6">Carregando compras...</p>
            </div>
            
            <div v-else-if="comprasFiltradas.length === 0" class="text-center py-8">
              <v-icon size="64" color="grey-lighten-1">mdi-cart-outline</v-icon>
              <p class="mt-4 text-h6 text-grey-darken-1">Nenhuma compra encontrada</p>
              <p class="text-grey-darken-1">Tente ajustar os filtros para ver resultados</p>
            </div>
            
            <v-data-table
              v-else
              :headers="headers.compras"
              :items="comprasFiltradas"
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
                  <v-icon color="success" class="mr-2" size="small">mdi-domain</v-icon>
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
                  @click="verDetalhes(item, 'compra')"
                  color="success"
                  icon
                  variant="text"
                >
                  <v-icon>mdi-eye</v-icon>
                  <v-tooltip activator="parent" location="top">Ver detalhes</v-tooltip>
                </v-btn>
              </template>
            </v-data-table>
          </v-tabs-window-item>
          
          <v-tabs-window-item value="vendas">
            
            <div v-if="loadingVendas" class="text-center py-8">
              <v-progress-circular indeterminate color="info" size="48"></v-progress-circular>
              <p class="mt-4 text-h6">Carregando vendas...</p>
            </div>
            
            <div v-else-if="vendasFiltradas.length === 0" class="text-center py-8">
              <v-icon size="64" color="grey-lighten-1">mdi-cash-register-outline</v-icon>
              <p class="mt-4 text-h6 text-grey-darken-1">Nenhuma venda encontrada</p>
              <p class="text-grey-darken-1">Tente ajustar os filtros para ver resultados</p>
            </div>
            
            <v-data-table
              v-else
              :headers="headers.vendas"
              :items="vendasFiltradas"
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
                  <v-icon color="info" class="mr-2" size="small">mdi-account</v-icon>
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
                  color="info"
                  icon
                  variant="text"
                >
                  <v-icon>mdi-eye</v-icon>
                  <v-tooltip activator="parent" location="top">Ver detalhes</v-tooltip>
                </v-btn>
              </template>
            </v-data-table>
          </v-tabs-window-item>
        </v-tabs-window>
      </v-card-text>
    </v-card>
    <PurchaseDetailsModal
      v-model="showDetailsModal"
      :compra="compraDetalhada"
    />
    <SaleDetailsModal
      v-model="showSaleDetailsModal"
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
import { comprasApi, vendasApi, produtosApi } from '@/services/api.js'
import PurchaseDetailsModal from '@/components/PurchaseDetailsModal.vue'
import SaleDetailsModal from '@/components/SaleDetailsModal.vue'
export default {
  name: 'RelatoriosView',
  components: {
    PurchaseDetailsModal,
    SaleDetailsModal
  },
  data() {
    return {
      tabAtiva: 'compras',
      compras: [],
      vendas: [],
      comprasFiltradas: [],
      vendasFiltradas: [],
      loadingCompras: false,
      loadingVendas: false,
      mensagem: null,
      showAlert: false,
      showDetailsModal: false,
      showSaleDetailsModal: false,
      compraDetalhada: null,
      vendaDetalhada: null,
      produtos: [],
      tiposOperacao: [
        { title: 'Todos', value: '' },
        { title: 'Compras', value: 'compras' },
        { title: 'Vendas', value: 'vendas' }
      ],
      filtros: {
        tipo: '',
        data_inicio: '',
        data_fim: ''
      },
      resumo: {
        totalCompras: 0,
        totalVendas: 0,
        valorCompras: 0,
        valorVendas: 0,
        lucroTotal: 0,
        ticketMedio: 0
      },
      headers: {
        compras: [
          { title: 'Data', key: 'created_at', sortable: true },
          { title: 'Fornecedor', key: 'fornecedor', sortable: true },
          { title: 'Produtos', key: 'produtos', sortable: false },
          { title: 'Total', key: 'total', sortable: true },
          { title: 'Ações', key: 'actions', sortable: false, width: 80 }
        ],
        vendas: [
          { title: 'Data', key: 'created_at', sortable: true },
          { title: 'Cliente', key: 'cliente', sortable: true },
          { title: 'Produtos', key: 'produtos', sortable: false },
          { title: 'Total', key: 'total', sortable: true },
          { title: 'Lucro', key: 'lucro', sortable: true },
          { title: 'Ações', key: 'actions', sortable: false, width: 80 }
        ]
      }
    }
  },
  watch: {
    mensagem(newVal) {
      this.showAlert = !!newVal
    }
  },
  async mounted() {
    await Promise.all([
      this.carregarCompras(),
      this.carregarVendas(),
      this.carregarProdutos()
    ])
    this.aplicarFiltros()
  },
  methods: {
    async carregarCompras() {
      this.loadingCompras = true
      try {
        const response = await comprasApi.listar()
        this.compras = response.data
      } catch (error) {
        this.mostrarMensagem('Erro ao carregar compras: ' + error.message, 'erro')
      } finally {
        this.loadingCompras = false
      }
    },
    async carregarVendas() {
      this.loadingVendas = true
      try {
        const response = await vendasApi.listar()
        this.vendas = response.data
      } catch (error) {
        this.mostrarMensagem('Erro ao carregar vendas: ' + error.message, 'erro')
      } finally {
        this.loadingVendas = false
      }
    },
    async carregarProdutos() {
      try {
        const response = await produtosApi.listar()
        this.produtos = response.data
      } catch (error) {
        this.mostrarMensagem('Erro ao carregar produtos: ' + error.message, 'erro')
      }
    },
    verDetalhes(item, tipo) {
      
      const dados = item.raw || item.item || item
      if (tipo === 'compra') {
        
        this.compraDetalhada = {
          ...dados,
          produtos: (dados.produtos || []).map(produto => {
            const produtoInfo = this.produtos.find(p => p.id === produto.id)
            return {
              ...produto,
              nome: produtoInfo?.nome || 'Produto não encontrado'
            }
          })
        }
        this.showDetailsModal = true
      } else if (tipo === 'venda') {
        
        this.vendaDetalhada = {
          ...dados,
          produtos: (dados.produtos || []).map(produto => {
            const produtoInfo = this.produtos.find(p => p.id === produto.id)
            const precoVenda = produto.pivot?.preco_unitario || produto.preco_unitario || 0
            const custoMedio = produto.pivot?.custo_medio || produto.custo_medio || produtoInfo?.custo_medio || 0
            const quantidade = produto.pivot?.quantidade || produto.quantidade || 0
            const subtotal = produto.pivot?.subtotal || produto.subtotal || (precoVenda * quantidade)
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
        this.showSaleDetailsModal = true
      }
    },
    fecharModalDetalhes() {
      this.showDetailsModal = false
      this.compraDetalhada = null
    },
    fecharModalDetalhesVenda() {
      this.showSaleDetailsModal = false
      this.vendaDetalhada = null
    },
    aplicarFiltros() {
      
      this.comprasFiltradas = this.compras.filter(compra => {
        if (this.filtros.tipo && this.filtros.tipo !== 'compras') return false
        const dataCompra = new Date(compra.created_at)
        if (this.filtros.data_inicio && dataCompra < new Date(this.filtros.data_inicio)) return false
        if (this.filtros.data_fim && dataCompra > new Date(this.filtros.data_fim + 'T23:59:59')) return false
        return true
      })
      
      this.vendasFiltradas = this.vendas.filter(venda => {
        if (this.filtros.tipo && this.filtros.tipo !== 'vendas') return false
        const dataVenda = new Date(venda.created_at)
        if (this.filtros.data_inicio && dataVenda < new Date(this.filtros.data_inicio)) return false
        if (this.filtros.data_fim && dataVenda > new Date(this.filtros.data_fim + 'T23:59:59')) return false
        return true
      })
      this.calcularResumo()
    },
    calcularResumo() {
      
      this.resumo.totalCompras = this.comprasFiltradas.length
      this.resumo.valorCompras = this.comprasFiltradas.reduce((total, compra) => {
        return total + parseFloat(compra.total || 0)
      }, 0)
      
      this.resumo.totalVendas = this.vendasFiltradas.length
      this.resumo.valorVendas = this.vendasFiltradas.reduce((total, venda) => {
        return total + parseFloat(venda.total || 0)
      }, 0)
      
      this.resumo.lucroTotal = this.vendasFiltradas.reduce((total, venda) => {
        return total + parseFloat(venda.lucro || 0)
      }, 0)
      
      this.resumo.ticketMedio = this.resumo.totalVendas > 0
        ? this.resumo.valorVendas / this.resumo.totalVendas
        : 0
    },
    calcularMargemLucro() {
      if (this.resumo.valorVendas === 0) return 0
      return ((this.resumo.lucroTotal / this.resumo.valorVendas) * 100).toFixed(1)
    },
    setPeriodo(periodo) {
      const hoje = new Date()
      let dataInicio = new Date()
      switch (periodo) {
        case 'hoje':
          dataInicio.setHours(0, 0, 0, 0)
          break
        case 'semana':
          dataInicio.setDate(hoje.getDate() - 7)
          break
        case 'mes':
          dataInicio.setMonth(hoje.getMonth() - 1)
          break
      }
      this.filtros.data_inicio = dataInicio.toISOString().split('T')[0]
      this.filtros.data_fim = hoje.toISOString().split('T')[0]
      this.aplicarFiltros()
    },
    limparFiltros() {
      this.filtros = {
        tipo: '',
        data_inicio: '',
        data_fim: ''
      }
      this.aplicarFiltros()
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
