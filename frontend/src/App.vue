<template>
  <v-app>
    
    <v-app-bar
      color="primary"
      elevation="4"
      dark
      app
    >
      <v-app-bar-title class="font-weight-bold">
        ERP Estoque
      </v-app-bar-title>
      
      <v-spacer></v-spacer>
      
      <v-btn
        v-for="item in navigationItems"
        :key="item.to"
        :to="item.to"
        text
        class="mx-1"
      >
        <v-icon left class="mr-2">{{ item.icon }}</v-icon>
        {{ item.title }}
      </v-btn>
    </v-app-bar>

    
    <v-main>
      <v-container fluid class="pa-4">
        <RouterView />
      </v-container>
    </v-main>

    
    <v-footer
      color="primary"
      dark
      app
      inset
    >
      <v-row justify="center" no-gutters>
        <v-col class="text-center">
          <strong>&copy; 2026 ERP Estoque</strong> - Sistema de Gestão
        </v-col>
      </v-row>
    </v-footer>
  </v-app>
</template>

<script setup>
import { RouterView } from 'vue-router'

const navigationItems = [
  { title: 'Produtos', to: '/produtos', icon: 'mdi-package-variant' },
  { title: 'Compras', to: '/compras', icon: 'mdi-cart' },
  { title: 'Vendas', to: '/vendas', icon: 'mdi-cash-register' },
  { title: 'Relatórios', to: '/relatorios', icon: 'mdi-chart-bar' }
]
</script>
