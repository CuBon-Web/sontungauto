<template>
  <div class="product-mua-cung-editor">
    <div class="pmc-toolbar">
      <div class="pmc-toolbar-left">
        <strong>Sản phẩm mua cùng</strong>
        <span class="pmc-badge">{{ selectedProducts.length }} đã chọn</span>
      </div>
    </div>

    <p class="pmc-note">
      Chọn sản phẩm hiển thị tại slider "Mua cùng" trên trang chi tiết. Kéo thả thứ tự bằng nút lên/xuống.
    </p>

    <div class="pmc-search">
      <vs-input
        class="w-100"
        v-model="keyword"
        placeholder="Tìm theo tên sản phẩm..."
        icon="search"
        @input="handleSearchInput"
      />
      <p v-if="searching" class="pmc-search-status">Đang tìm...</p>
    </div>

    <div v-if="searchResults.length" class="pmc-search-results">
      <div
        v-for="product in searchResults"
        :key="'search-' + product.id"
        class="pmc-search-item"
      >
        <img :src="productThumb(product)" :alt="product.name" class="pmc-thumb" />
        <div class="pmc-search-info">
          <span class="pmc-search-name">{{ product.name }}</span>
          <span class="pmc-search-price">{{ formatPrice(product.discount || product.price) }}</span>
        </div>
        <el-button
          v-if="!isSelected(product.id)"
          size="mini"
          type="primary"
          plain
          native-type="button"
          @click="addProduct(product)"
        >
          Thêm
        </el-button>
        <span v-else class="pmc-added">Đã chọn</span>
      </div>
    </div>
    <p v-else-if="keyword.trim() && !searching" class="pmc-empty-search">Không tìm thấy sản phẩm phù hợp.</p>

    <div v-if="selectedProducts.length" class="pmc-selected-list">
      <div
        v-for="(product, index) in selectedProducts"
        :key="'selected-' + product.id"
        class="pmc-selected-row"
      >
        <span class="pmc-index">#{{ index + 1 }}</span>
        <img :src="productThumb(product)" :alt="product.name" class="pmc-thumb" />
        <div class="pmc-selected-info">
          <span class="pmc-selected-name">{{ product.name }}</span>
          <span class="pmc-selected-price">{{ formatPrice(product.discount || product.price) }}</span>
        </div>
        <div class="pmc-selected-actions">
          <el-button
            size="mini"
            circle
            icon="el-icon-arrow-up"
            native-type="button"
            :disabled="index === 0"
            @click="moveProduct(index, -1)"
          />
          <el-button
            size="mini"
            circle
            icon="el-icon-arrow-down"
            native-type="button"
            :disabled="index === selectedProducts.length - 1"
            @click="moveProduct(index, 1)"
          />
          <el-button
            size="mini"
            circle
            type="danger"
            icon="el-icon-delete"
            native-type="button"
            @click="removeProduct(index)"
          />
        </div>
      </div>
    </div>
    <div v-else class="pmc-empty">
      <i class="el-icon-goods"></i>
      <p>Chưa chọn sản phẩm mua cùng. Dùng ô tìm kiếm phía trên để thêm nhanh.</p>
    </div>
  </div>
</template>

<script>
import { HTTP } from "../../core/plugins/http";

export function normalizeBuyTogether(ids) {
  if (!Array.isArray(ids)) return [];
  return [...new Set(ids.map((id) => parseInt(id, 10)).filter((id) => id > 0))];
}

export function parseBuyTogether(raw) {
  if (!raw) return [];
  let parsed = raw;
  if (typeof raw === "string") {
    try {
      parsed = JSON.parse(raw);
    } catch (e) {
      return [];
    }
  }
  return normalizeBuyTogether(parsed);
}

export default {
  name: "product-mua-cung",
  props: {
    value: {
      type: Array,
      default: () => []
    },
    excludeId: {
      type: [Number, String],
      default: 0
    }
  },
  data() {
    return {
      keyword: "",
      searchResults: [],
      selectedProducts: [],
      searching: false,
      searchTimer: null,
      syncingFromParent: false
    };
  },
  watch: {
    value: {
      immediate: true,
      deep: true,
      handler(next) {
        const ids = normalizeBuyTogether(next);
        const currentIds = this.selectedProducts.map((item) => item.id);
        if (JSON.stringify(ids) === JSON.stringify(currentIds)) return;
        this.loadSelectedProducts(ids);
      }
    }
  },
  beforeDestroy() {
    if (this.searchTimer) clearTimeout(this.searchTimer);
  },
  methods: {
    productThumb(product) {
      if (!product || !product.images) return "";
      try {
        const images = typeof product.images === "string" ? JSON.parse(product.images) : product.images;
        return Array.isArray(images) && images.length ? images[0] : "";
      } catch (e) {
        return "";
      }
    },
    formatPrice(value) {
      const amount = Number(value || 0);
      if (!amount) return "";
      return `${amount.toLocaleString("vi-VN")}₫`;
    },
    isSelected(id) {
      return this.selectedProducts.some((item) => Number(item.id) === Number(id));
    },
    emitIds() {
      if (this.syncingFromParent) return;
      this.$emit(
        "input",
        this.selectedProducts.map((item) => Number(item.id))
      );
    },
    syncSelectedProducts(next) {
      this.selectedProducts = next;
      this.emitIds();
    },
    async loadSelectedProducts(ids) {
      if (!ids.length) {
        this.selectedProducts = [];
        return;
      }
      this.syncingFromParent = true;
      try {
        const response = await HTTP.post("/api/product/picker-lookup", { ids });
        const list = Array.isArray(response.data.data) ? response.data.data : [];
        const map = list.reduce((acc, item) => {
          acc[item.id] = item;
          return acc;
        }, {});
        this.selectedProducts = ids.map((id) => map[id]).filter(Boolean);
      } catch (e) {
        this.selectedProducts = [];
      } finally {
        this.$nextTick(() => {
          this.syncingFromParent = false;
        });
      }
    },
    handleSearchInput() {
      if (this.searchTimer) clearTimeout(this.searchTimer);
      const keyword = (this.keyword || "").trim();
      if (!keyword) {
        this.searchResults = [];
        this.searching = false;
        return;
      }
      this.searchTimer = setTimeout(() => {
        this.searchProducts(keyword);
      }, 350);
    },
    async searchProducts(keyword) {
      this.searching = true;
      try {
        const response = await HTTP.post("/api/product/picker-search", {
          keyword,
          exclude_id: Number(this.excludeId) || 0,
          limit: 20
        });
        this.searchResults = Array.isArray(response.data.data) ? response.data.data : [];
      } catch (e) {
        this.searchResults = [];
      } finally {
        this.searching = false;
      }
    },
    addProduct(product) {
      if (!product || this.isSelected(product.id)) return;
      this.syncSelectedProducts([...this.selectedProducts, product]);
      this.keyword = "";
      this.searchResults = [];
    },
    removeProduct(index) {
      this.syncSelectedProducts(this.selectedProducts.filter((_, i) => i !== index));
    },
    moveProduct(index, direction) {
      const target = index + direction;
      if (target < 0 || target >= this.selectedProducts.length) return;
      const next = [...this.selectedProducts];
      const [moved] = next.splice(index, 1);
      next.splice(target, 0, moved);
      this.syncSelectedProducts(next);
    }
  }
};
</script>

<style scoped>
.product-mua-cung-editor {
  margin-bottom: 16px;
}
.pmc-toolbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 8px;
}
.pmc-toolbar-left {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}
.pmc-badge {
  font-size: 12px;
  background: #eff6ff;
  color: #1d4ed8;
  border-radius: 999px;
  padding: 2px 10px;
}
.pmc-note {
  margin: 0 0 12px;
  font-size: 12px;
  color: #6b7280;
}
.pmc-search {
  margin-bottom: 10px;
}
.pmc-search-status {
  margin: 6px 0 0;
  font-size: 12px;
  color: #6b7280;
}
.pmc-search-results {
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  max-height: 240px;
  overflow: auto;
  margin-bottom: 12px;
  background: #fff;
}
.pmc-search-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 10px;
  border-bottom: 1px solid #f3f4f6;
}
.pmc-search-item:last-child {
  border-bottom: none;
}
.pmc-thumb {
  width: 44px;
  height: 44px;
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #eee;
  flex-shrink: 0;
}
.pmc-search-info,
.pmc-selected-info {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: 2px;
}
.pmc-search-name,
.pmc-selected-name {
  font-size: 13px;
  font-weight: 600;
  color: #111827;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.pmc-search-price,
.pmc-selected-price {
  font-size: 12px;
  color: #059669;
}
.pmc-added {
  font-size: 12px;
  color: #6b7280;
  white-space: nowrap;
}
.pmc-empty-search {
  margin: 0 0 12px;
  font-size: 12px;
  color: #6b7280;
}
.pmc-selected-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.pmc-selected-row {
  display: flex;
  align-items: center;
  gap: 10px;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 8px 10px;
  background: #fff;
}
.pmc-index {
  font-size: 11px;
  font-weight: 700;
  color: #2563eb;
  background: #eff6ff;
  border-radius: 6px;
  padding: 2px 6px;
  flex-shrink: 0;
}
.pmc-selected-actions {
  display: flex;
  gap: 4px;
  flex-shrink: 0;
}
.pmc-empty {
  border: 1px dashed #d1d5db;
  border-radius: 8px;
  padding: 20px 16px;
  text-align: center;
  color: #6b7280;
  background: #fff;
}
.pmc-empty i {
  font-size: 26px;
  margin-bottom: 8px;
  display: block;
}
</style>
