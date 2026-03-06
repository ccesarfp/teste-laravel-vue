<template>
  <div>
    
    <v-card class="mb-6" elevation="2">
      <v-card-title class="d-flex align-center">
        <v-icon color="primary" class="mr-3">mdi-package-variant</v-icon>
        Gerenciamento de Produtos
      </v-card-title>
      <v-card-subtitle>
        Cadastre e gerencie os produtos do seu estoque
      </v-card-subtitle>
    </v-card>
    
    <v-card elevation="2">
      <v-card-title class="d-flex align-center justify-space-between">
        <span>
          <v-icon color="primary" class="mr-2">mdi-format-list-bulleted</v-icon>
          Lista de Produtos
        </span>
        <div class="d-flex align-center">
          <v-chip color="info" small class="mr-2">
            {{ produtos.length }} produtos
          </v-chip>
          <v-btn
            @click="abrirModalCadastro"
            color="primary"
            elevation="2"
          >
            <v-icon left>mdi-plus</v-icon>
            Cadastrar Produto
          </v-btn>
        </div>
      </v-card-title>
      <v-card-text>
        
        <div v-if="loading" class="text-center py-8">
          <v-progress-circular indeterminate color="primary" size="48"></v-progress-circular>
          <p class="mt-4 text-h6">Carregando produtos...</p>
        </div>
        
        <div v-else-if="produtos.length === 0" class="text-center py-8">
          <v-icon size="64" color="grey-lighten-1">mdi-package-variant</v-icon>
          <p class="mt-4 text-h6 text-grey-darken-1">Nenhum produto cadastrado</p>
          <p class="text-grey-darken-1">Cadastre seu primeiro produto clicando no botão acima</p>
        </div>
        
        <v-data-table
          v-else
          :headers="headers"
          :items="produtos"
          class="elevation-1"
          no-data-text="Nenhum produto encontrado"
        >
          
          <template #item.estoque="item">
            <v-chip
              :color="item.value < 5 ? 'error' : item.value < 20 ? 'warning' : 'success'"
              small
            >
              {{ item.value || 0 }} unidades
            </v-chip>
          </template>
          
          <template #item.custo_medio="item">
            <span class="font-weight-medium">
              R$ {{ formatarMoeda(item.value) }}
            </span>
          </template>
          <template #item.preco_venda="item">
            <span class="font-weight-medium">
              R$ {{ formatarMoeda(item.value) }}
            </span>
          </template>
          
          <template #item.actions="item">
            <v-btn
              @click="editarProduto(item.item)"
              color="primary"
              icon
              variant="text"
              class="mr-2"
            >
              <v-icon>mdi-pencil</v-icon>
              <v-tooltip activator="parent" location="top">Editar</v-tooltip>
            </v-btn>
            <v-btn
              @click="deletarProduto(item.item.id)"
              color="error"
              icon
              variant="text"
            >
              <v-icon>mdi-delete</v-icon>
              <v-tooltip activator="parent" location="top">Excluir</v-tooltip>
            </v-btn>
          </template>
        </v-data-table>
      </v-card-text>
    </v-card>
    
    <v-dialog v-model="showModal" max-width="600" persistent>
      <v-card>
        <v-card-title class="d-flex align-center justify-space-between">
          <span class="d-flex align-center">
            <v-icon :color="editando ? 'warning' : 'primary'" class="mr-2">
              {{ editando ? 'mdi-pencil' : 'mdi-plus-circle' }}
            </v-icon>
            {{ editando ? 'Editar Produto' : 'Cadastrar Produto' }}
          </span>
          <v-btn @click="fecharModal" icon variant="text">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-card-text>
          <v-form @submit.prevent="salvarProduto" ref="form">
            <v-row>
              <v-col cols="12">
                <v-text-field
                  v-model="produto.nome"
                  label="Nome do Produto"
                  required
                  :rules="[v => !!v || 'Nome é obrigatório', v => (v && v.length >= 3) || 'Nome deve ter pelo menos 3 caracteres']"
                  prepend-inner-icon="mdi-tag"
                  variant="outlined"
                  autofocus
                ></v-text-field>
              </v-col>
              <v-col cols="12">
                <v-text-field
                  v-model.number="produto.preco_venda"
                  label="Preço de Venda Sugerido"
                  type="number"
                  step="0.01"
                  min="0.01"
                  required
                  :rules="[v => !!v || 'Preço é obrigatório', v => v > 0 || 'Preço deve ser maior que 0']"
                  prepend-inner-icon="mdi-currency-brl"
                  variant="outlined"
                ></v-text-field>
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
            @click="salvarProduto"
            :color="editando ? 'warning' : 'primary'"
            :loading="loading"
          >
            <v-icon left>mdi-content-save</v-icon>
            {{ editando ? 'Atualizar' : 'Cadastrar' }}
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
    
    <v-dialog v-model="showDeleteDialog" max-width="400" persistent>
      <v-card>
        <v-card-title class="d-flex align-center">
          <v-icon color="error" class="mr-2">mdi-delete</v-icon>
          Confirmar Exclusão
        </v-card-title>
        <v-card-text>
          <p>Tem certeza que deseja excluir este produto?</p>
          <p class="text-grey-darken-1">Esta ação não pode ser desfeita.</p>
        </v-card-text>
        <v-card-actions class="pa-4">
          <v-spacer></v-spacer>
          <v-btn @click="showDeleteDialog = false" color="secondary" variant="outlined">
            Cancelar
          </v-btn>
          <v-btn @click="confirmarExclusao" color="error" :loading="loading">
            <v-icon left>mdi-delete</v-icon>
            Excluir
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
    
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
      <template v-slot:actions>
        <v-btn @click="showAlert = false" icon variant="text">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </template>
    </v-snackbar>
  </div>
</template>
<script>
import { produtosApi } from '@/services/api.js'
export default {
  name: 'ProdutosView',
  data() {
    return {
      produtos: [],
      loading: false,
      editando: false,
      produto: {
        nome: '',
        preco_venda: ''
      },
      mensagem: null,
      showAlert: false,
      showModal: false,
      showDeleteDialog: false,
      produtoParaExcluir: null,
      headers: [
        { title: 'ID', key: 'id', sortable: true },
        { title: 'Nome', key: 'nome', sortable: true },
        { title: 'Custo Médio', key: 'custo_medio', sortable: true },
        { title: 'Preço de Venda', key: 'preco_venda', sortable: true },
        { title: 'Estoque', key: 'estoque', sortable: true },
        { title: 'Ações', key: 'actions', sortable: false, width: 100 }
      ]
    }
  },
  watch: {
    mensagem(newVal) {
      this.showAlert = !!newVal
    }
  },
  async mounted() {
    await this.carregarProdutos()
  },
  methods: {
    async carregarProdutos() {
      this.loading = true
      try {
        const response = await produtosApi.listar()
        this.produtos = response.data
      } catch (error) {
        this.mostrarMensagem('Erro ao carregar produtos: ' + error.message, 'erro')
      } finally {
        this.loading = false
      }
    },
    async salvarProduto() {
      if (!this.$refs.form?.validate()) return
      try {
        if (this.editando) {
          await produtosApi.atualizar(this.produto.id, this.produto)
          this.mostrarMensagem('Produto atualizado com sucesso!', 'sucesso')
        } else {
          await produtosApi.criar(this.produto)
          this.mostrarMensagem('Produto cadastrado com sucesso!', 'sucesso')
        }
        this.fecharModal()
        await this.carregarProdutos()
      } catch (error) {
        const erro = error.response?.data?.message || error.message
        this.mostrarMensagem('Erro ao salvar produto: ' + erro, 'erro')
      }
    },
    editarProduto(produto) {
      this.editando = true
      this.produto = { ...produto }
      this.showModal = true
    },
    abrirModalCadastro() {
      this.editando = false
      this.limparFormulario()
      this.showModal = true
    },
    fecharModal() {
      this.showModal = false
      this.limparFormulario()
    },
    async deletarProduto(id) {
      this.produtoParaExcluir = id
      this.showDeleteDialog = true
    },
    async confirmarExclusao() {
      if (!this.produtoParaExcluir) return
      this.loading = true
      try {
        await produtosApi.deletar(this.produtoParaExcluir)
        this.mostrarMensagem('Produto excluído com sucesso!', 'sucesso')
        await this.carregarProdutos()
      } catch (error) {
        const erro = error.response?.data?.message || error.message
        this.mostrarMensagem('Erro ao excluir produto: ' + erro, 'erro')
      } finally {
        this.loading = false
        this.showDeleteDialog = false
        this.produtoParaExcluir = null
      }
    },
    limparFormulario() {
      this.editando = false
      this.produto = {
        nome: '',
        preco_venda: ''
      }
      if (this.$refs.form) {
        this.$refs.form.resetValidation()
      }
    },
    formatarMoeda(valor) {
      if (!valor || isNaN(valor)) return '0,00'
      return parseFloat(valor).toFixed(2).replace('.', ',')
    },
    mostrarMensagem(texto, tipo) {
      this.mensagem = { texto, tipo }
    }
  }
}
</script>
