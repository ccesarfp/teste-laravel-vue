import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  }
})

export const produtosApi = {
  listar: () => api.get('/produtos'),
  criar: (produto) => api.post('/produtos', produto),
  buscar: (id) => api.get(`/produtos/${id}`),
  atualizar: (id, produto) => api.put(`/produtos/${id}`, produto),
  deletar: (id) => api.delete(`/produtos/${id}`)
}

export const comprasApi = {
  listar: () => api.get('/compras'),
  criar: (compra) => api.post('/compras', compra),
  buscar: (id) => api.get(`/compras/${id}`)
}

export const vendasApi = {
  listar: () => api.get('/vendas'),
  criar: (venda) => api.post('/vendas', venda),
  buscar: (id) => api.get(`/vendas/${id}`),
  cancelar: (id) => api.post(`/vendas/${id}/cancelar`)
}

export default api
