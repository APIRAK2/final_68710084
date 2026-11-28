<template>
  <main class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <p class="text-uppercase text-muted small mb-1">Our collection</p>
        <h1 class="h2 mb-0">รายการสินค้า</h1>
      </div>
      <div class="d-flex align-items-center gap-3">
        <span v-if="!loading" class="text-muted">{{ products.length }} รายการ</span>
        <router-link class="btn btn-outline-primary btn-sm" :to="isLoggedIn ? '/Product' : '/Login'">
          {{ isLoggedIn ? 'จัดการสินค้า' : 'เข้าสู่ระบบเพื่อจัดการ' }}
        </router-link>
      </div>
    </div>

    <div v-if="loading" class="text-center py-5">กำลังโหลดสินค้า...</div>
    <div v-else-if="error" class="alert alert-danger" role="alert">
      {{ error }}
      <button class="btn btn-sm btn-outline-danger ms-2" @click="fetchProducts">ลองอีกครั้ง</button>
    </div>
    <div v-else-if="products.length" class="product-grid">
      <article v-for="product in products" :key="product.product_id" class="card product-card h-100">
        <img
          class="card-img-top product-image"
          :src="productImage(product.image)"
          :alt="product.product_name"
          loading="lazy"
          @error="usePlaceholder"
        />
        <div class="card-body d-flex flex-column">
          <h2 class="h5 card-title">{{ product.product_name }}</h2>
          <p class="card-text text-secondary flex-grow-1">
            {{ product.description || 'สินค้าคุณภาพดี คัดสรรมาเพื่อคุณ' }}
          </p>
          <p class="mb-0 fw-bold text-primary">{{ formatPrice(product.price) }} บาท</p>
          <button class="btn btn-primary">สั่งซื้อ</button>
        </div>
      </article>
    </div>
    <div v-else class="text-center text-muted py-5">ยังไม่มีสินค้าในขณะนี้</div>
  </main>
</template>

<script>
import { onMounted, ref } from "vue";
import placeholderImage from "../assets/image/product-placeholder.svg";

const API_URL = "http://localhost/project-68710084-2/php_api/api_product.php";

export default {
  name: "ProductsPage",
  setup() {
    const products = ref([]);
    const loading = ref(true);
    const error = ref("");
    const isLoggedIn = ref(false);

    const fetchProducts = async () => {
      loading.value = true;
      error.value = "";
      try {
        const response = await fetch(API_URL);
        if (!response.ok) throw new Error("ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้");
        const result = await response.json();
        if (!result.success) throw new Error(result.message || "ไม่สามารถดึงข้อมูลสินค้าได้");
        products.value = result.data || [];
      } catch (err) {
        error.value = err.message;
      } finally {
        loading.value = false;
      }
    };

    const productImage = (image) => image
      ? `http://localhost/project-68710084-2/php_api/uploads/${encodeURIComponent(image)}`
      : placeholderImage;

    const usePlaceholder = (event) => {
      event.target.onerror = null;
      event.target.src = placeholderImage;
    };

    const formatPrice = (price) => Number(price || 0).toLocaleString("th-TH", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });

    onMounted(() => {
      isLoggedIn.value = localStorage.getItem("adminLogin") === "true";
      fetchProducts();
    });
    return { products, loading, error, isLoggedIn, fetchProducts, productImage, usePlaceholder, formatPrice };
  }
};
</script>

<style scoped>
.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
  gap: 1.5rem;
}
.product-card {
  overflow: hidden;
  border-color: #e9e5df;
  border-radius: 14px;
  box-shadow: 0 5px 18px rgba(0, 0, 0, .06);
}
.product-image {
  height: 230px;
  object-fit: cover;
  background: #f2f0ec;
}
@media (max-width: 575px) {
  .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; }
  .product-image { height: 160px; }
  .card-body { padding: .8rem; }
}
</style>
