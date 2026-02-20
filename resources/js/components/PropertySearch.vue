<template>
  <div class="property-search p-6 max-w-5xl mx-auto">
    <h1 class="text-2xl font-semibold mb-6">Property Search</h1>

    <el-form :model="form" label-width="100px" label-position="top" class="search-form mb-6">
      <el-row :gutter="16">
        <el-col :xs="24" :sm="12" :md="8">
          <el-form-item label="Name">
            <el-input
              v-model="form.name"
              placeholder="Partial name match"
              clearable
              @keyup.enter="search"
            />
          </el-form-item>
        </el-col>
        <el-col :xs="24" :sm="12" :md="4">
          <el-form-item label="Bedrooms">
            <el-input-number v-model="form.bedrooms" :min="0" :max="20" controls-position="right" class="w-full" />
          </el-form-item>
        </el-col>
        <el-col :xs="24" :sm="12" :md="4">
          <el-form-item label="Bathrooms">
            <el-input-number v-model="form.bathrooms" :min="0" :max="20" controls-position="right" class="w-full" />
          </el-form-item>
        </el-col>
        <el-col :xs="24" :sm="12" :md="4">
          <el-form-item label="Storeys">
            <el-input-number v-model="form.storeys" :min="0" :max="10" controls-position="right" class="w-full" />
          </el-form-item>
        </el-col>
        <el-col :xs="24" :sm="12" :md="4">
          <el-form-item label="Garages">
            <el-input-number v-model="form.garages" :min="0" :max="10" controls-position="right" class="w-full" />
          </el-form-item>
        </el-col>
        <el-col :xs="24" :sm="12" :md="6">
          <el-form-item label="Price min ($)">
            <el-input-number
              v-model="form.price_min"
              :min="0"
              :controls="false"
              placeholder="Min"
              class="w-full"
            />
          </el-form-item>
        </el-col>
        <el-col :xs="24" :sm="12" :md="6">
          <el-form-item label="Price max ($)">
            <el-input-number
              v-model="form.price_max"
              :min="0"
              :controls="false"
              placeholder="Max"
              class="w-full"
            />
          </el-form-item>
        </el-col>
      </el-row>
      <el-form-item>
        <el-button type="primary" :loading="loading" @click="search">
          <el-icon v-if="loading" class="is-loading"><Loading /></el-icon>
          <span>{{ loading ? 'Searching...' : 'Search' }}</span>
        </el-button>
        <el-button @click="reset">Reset</el-button>
      </el-form-item>
    </el-form>

    <div v-if="loading" class="search-indicator flex items-center gap-2 mb-4 text-gray-500">
      <el-icon class="is-loading" :size="20"><Loading /></el-icon>
      <span>Searching properties...</span>
    </div>

    <el-table
      v-if="!loading && results.length > 0"
      :data="results"
      stripe
      border
      style="width: 100%"
      class="results-table"
    >
      <el-table-column prop="name" label="Name" min-width="140" />
      <el-table-column prop="bedrooms" label="Bedrooms" width="100" align="center" />
      <el-table-column prop="bathrooms" label="Bathrooms" width="100" align="center" />
      <el-table-column prop="storeys" label="Storeys" width="100" align="center" />
      <el-table-column prop="garages" label="Garages" width="100" align="center" />
      <el-table-column prop="price" label="Price ($)" width="120" align="right">
        <template #default="{ row }">
          {{ formatPrice(row.price) }}
        </template>
      </el-table-column>
    </el-table>

    <el-empty
      v-else-if="!loading && hasSearched && results.length === 0"
      description="No properties found matching your criteria."
      :image-size="120"
    />

    <div v-else-if="!loading && !hasSearched" class="text-gray-500 text-center py-8">
      Enter search criteria and click Search to find properties.
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import axios from 'axios';
import { Loading } from '@element-plus/icons-vue';

const loading = ref(false);
const hasSearched = ref(false);
const results = ref([]);

const form = reactive({
  name: '',
  bedrooms: undefined,
  bathrooms: undefined,
  storeys: undefined,
  garages: undefined,
  price_min: undefined,
  price_max: undefined,
});

function buildParams() {
  const params = new URLSearchParams();
  if (form.name && form.name.trim()) params.append('name', form.name.trim());
  if (form.bedrooms != null && form.bedrooms !== '') params.append('bedrooms', form.bedrooms);
  if (form.bathrooms != null && form.bathrooms !== '') params.append('bathrooms', form.bathrooms);
  if (form.storeys != null && form.storeys !== '') params.append('storeys', form.storeys);
  if (form.garages != null && form.garages !== '') params.append('garages', form.garages);
  if (form.price_min != null && form.price_min !== '') params.append('price_min', form.price_min);
  if (form.price_max != null && form.price_max !== '') params.append('price_max', form.price_max);
  return params;
}

async function search() {
  loading.value = true;
  hasSearched.value = true;
  results.value = [];
  try {
    const params = buildParams();
    const url = `/api/properties/search${params.toString() ? '?' + params.toString() : ''}`;
    const { data } = await axios.get(url);
    results.value = data.data || [];
  } catch (err) {
    results.value = [];
    console.error(err);
  } finally {
    loading.value = false;
  }
}

function reset() {
  form.name = '';
  form.bedrooms = undefined;
  form.bathrooms = undefined;
  form.storeys = undefined;
  form.garages = undefined;
  form.price_min = undefined;
  form.price_max = undefined;
  hasSearched.value = false;
  results.value = [];
}

function formatPrice(value) {
  if (value == null) return '';
  return Number(value).toLocaleString();
}
</script>

<style scoped>
.property-search {
  font-family: var(--el-font-family);
}
.results-table {
  margin-top: 1rem;
}
</style>
