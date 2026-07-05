<template>
  <div class="seed-reviews-editor">
    <div class="seed-reviews-toolbar">
      <div class="seed-reviews-toolbar-left">
        <strong>Seeding Reviews</strong>
        <span class="seed-reviews-badge">{{ localReviews.length }} đánh giá</span>
        <span v-if="localReviews.length" class="seed-reviews-badge seed-reviews-badge--avg">
          TB {{ averageRating }} ★
        </span>
      </div>
      <div class="seed-reviews-toolbar-right">
        <el-button size="small" plain @click="addSampleReviews">+ Mẫu nhanh</el-button>
        <el-button size="small" type="primary" plain @click="addReview">+ Thêm đánh giá</el-button>
      </div>
    </div>

    <p class="seed-reviews-note">
      Tạo đánh giá seeding độc lập cho sản phẩm: tên khách, xe đang dùng, sao, nội dung, ảnh feedback và thời gian.
    </p>

    <div v-if="!localReviews.length" class="seed-reviews-empty">
      <i class="el-icon-chat-line-square"></i>
      <p>Chưa có đánh giá seeding. Bấm <strong>Thêm đánh giá</strong> hoặc <strong>Mẫu nhanh</strong> để bắt đầu.</p>
    </div>

    <el-collapse v-else v-model="activePanels" class="seed-reviews-collapse">
      <el-collapse-item
        v-for="(review, index) in localReviews"
        :key="review._key"
        :name="review._key"
      >
        <template slot="title">
          <div class="seed-review-headline">
            <div class="seed-review-head">
              <span class="seed-review-index">#{{ index + 1 }}</span>
              <span class="seed-review-title">{{ reviewTitle(review, index) }}</span>
              <span class="seed-review-stars-inline">{{ starLabel(review.rating) }}</span>
              <span v-if="review.reviewed_at" class="seed-review-date-inline">{{ formatDisplayDate(review.reviewed_at) }}</span>
            </div>
            <div class="seed-review-actions" @click.stop>
              <el-button size="mini" circle icon="el-icon-document-copy" title="Nhân bản" @click="duplicateReview(index)" />
              <el-button size="mini" circle type="danger" icon="el-icon-delete" title="Xóa" @click="removeReview(index)" />
            </div>
          </div>
        </template>

        <div class="seed-review-body">
          <div class="seed-review-grid">
            <div class="form-group">
              <label>Tên khách hàng</label>
              <vs-input
                class="w-100"
                v-model="review.customer_name"
                placeholder="VD: Nguyễn Văn An"
              />
            </div>
            <div class="form-group">
              <label>Tên xe đang sử dụng</label>
              <vs-input
                class="w-100"
                v-model="review.vehicle_name"
                placeholder="VD: Toyota Camry 2020"
              />
            </div>
            <div class="form-group">
              <label>Đánh giá sao</label>
              <div class="seed-star-picker">
                <button
                  v-for="star in 5"
                  :key="'star-' + index + '-' + star"
                  type="button"
                  class="seed-star-btn"
                  :class="{ active: star <= Number(review.rating) }"
                  @click="setRating(index, star)"
                >
                  ★
                </button>
                <span class="seed-star-text">{{ review.rating }}/5</span>
              </div>
            </div>
            <div class="form-group">
              <label>Thời gian feedback</label>
              <vs-input
                class="w-100"
                type="datetime-local"
                v-model="review.reviewed_at"
              />
            </div>
          </div>

          <div class="form-group">
            <label>Nội dung đánh giá</label>
            <vs-textarea
              class="w-100"
              v-model="review.content"
              placeholder="Nhập nội dung phản hồi của khách hàng..."
              rows="4"
            />
          </div>

          <div class="form-group">
            <label>Ảnh feedback</label>
            <ImageMulti v-model="review.images" :title="'review-' + index" />
            <small class="seed-reviews-muted">Có thể upload nhiều ảnh thực tế từ khách hàng.</small>
          </div>
        </div>
      </el-collapse-item>
    </el-collapse>
  </div>
</template>

<script>
import ImageMulti from "./upload_image_multi";

export function createEmptySeedReview() {
  return {
    _key: `sr-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`,
    customer_name: "",
    vehicle_name: "",
    rating: 5,
    content: "",
    images: [],
    reviewed_at: formatDatetimeLocal(new Date())
  };
}

export function normalizeSeedReviews(reviews) {
  if (!Array.isArray(reviews)) return [];
  return reviews
    .map((item) => ({
      customer_name: String(item.customer_name || "").trim(),
      vehicle_name: String(item.vehicle_name || "").trim(),
      rating: Math.min(5, Math.max(1, parseInt(item.rating, 10) || 5)),
      content: String(item.content || "").trim(),
      images: Array.isArray(item.images) ? item.images.filter(Boolean) : [],
      reviewed_at: String(item.reviewed_at || "").trim()
    }))
    .filter((item) => item.customer_name || item.content || item.vehicle_name);
}

export function parseSeedReviews(raw) {
  if (!raw) return [];
  let parsed = raw;
  if (typeof raw === "string") {
    try {
      parsed = JSON.parse(raw);
    } catch (e) {
      return [];
    }
  }
  if (!Array.isArray(parsed)) return [];
  return normalizeSeedReviews(parsed).map((item) => ({
    ...createEmptySeedReview(),
    ...item,
    _key: `sr-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`
  }));
}

function formatDatetimeLocal(date) {
  const pad = (n) => String(n).padStart(2, "0");
  return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
}

function shiftDays(date, days) {
  const next = new Date(date);
  next.setDate(next.getDate() + days);
  return next;
}

export default {
  name: "seed-reviews-editor",
  components: { ImageMulti },
  props: {
    value: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      activePanels: []
    };
  },
  computed: {
    localReviews: {
      get() {
        return Array.isArray(this.value) ? this.value : [];
      },
      set(next) {
        this.$emit("input", next);
      }
    },
    averageRating() {
      if (!this.localReviews.length) return "0.0";
      const total = this.localReviews.reduce((sum, item) => sum + (Number(item.rating) || 0), 0);
      return (total / this.localReviews.length).toFixed(1);
    }
  },
  methods: {
    emitReviews(next) {
      this.$emit("input", next);
    },
    addReview() {
      const review = createEmptySeedReview();
      const next = [...this.localReviews, review];
      this.emitReviews(next);
      this.activePanels = [review._key];
    },
    addSampleReviews() {
      const samples = [
        {
          customer_name: "Nguyễn Văn An",
          vehicle_name: "Toyota Camry 2020",
          rating: 5,
          content: "Sản phẩm chất lượng, lắp nhanh và đúng mô tả. Rất hài lòng với dịch vụ tư vấn.",
          images: [],
          reviewed_at: formatDatetimeLocal(shiftDays(new Date(), -3))
        },
        {
          customer_name: "Trần Minh Khoa",
          vehicle_name: "Honda Civic 2019",
          rating: 4,
          content: "Giao hàng đúng hẹn, nhân viên hỗ trợ nhiệt tình. Sẽ quay lại mua thêm.",
          images: [],
          reviewed_at: formatDatetimeLocal(shiftDays(new Date(), -10))
        },
        {
          customer_name: "Lê Thu Hà",
          vehicle_name: "Mazda 3 2021",
          rating: 5,
          content: "Đóng gói cẩn thận, sản phẩm như hình. Cảm ơn shop!",
          images: [],
          reviewed_at: formatDatetimeLocal(shiftDays(new Date(), -18))
        }
      ];
      const next = [
        ...this.localReviews,
        ...samples.map((item) => ({
          ...createEmptySeedReview(),
          ...item,
          _key: `sr-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`
        }))
      ];
      this.emitReviews(next);
      this.activePanels = next.slice(-1).map((item) => item._key);
    },
    duplicateReview(index) {
      const source = this.localReviews[index];
      if (!source) return;
      const copy = {
        ...createEmptySeedReview(),
        customer_name: source.customer_name,
        vehicle_name: source.vehicle_name,
        rating: source.rating,
        content: source.content,
        images: Array.isArray(source.images) ? [...source.images] : [],
        reviewed_at: formatDatetimeLocal(new Date())
      };
      const next = [...this.localReviews];
      next.splice(index + 1, 0, copy);
      this.emitReviews(next);
      this.activePanels = [copy._key];
    },
    removeReview(index) {
      const next = this.localReviews.filter((_, i) => i !== index);
      this.emitReviews(next);
    },
    setRating(index, star) {
      const next = this.localReviews.map((item, i) =>
        i === index ? { ...item, rating: star } : item
      );
      this.emitReviews(next);
    },
    reviewTitle(review, index) {
      if (review.customer_name) return review.customer_name;
      if (review.vehicle_name) return review.vehicle_name;
      return `Đánh giá #${index + 1}`;
    },
    starLabel(rating) {
      const value = Math.min(5, Math.max(0, Number(rating) || 0));
      return "★".repeat(value) + "☆".repeat(5 - value);
    },
    formatDisplayDate(value) {
      if (!value) return "";
      const date = new Date(value);
      if (Number.isNaN(date.getTime())) return value;
      const pad = (n) => String(n).padStart(2, "0");
      return `${pad(date.getDate())}/${pad(date.getMonth() + 1)}/${date.getFullYear()} ${pad(date.getHours())}:${pad(date.getMinutes())}`;
    }
  }
};
</script>

<style scoped>
.seed-reviews-editor {
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  padding: 14px;
  background: #fafbfc;
}
.seed-reviews-toolbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  margin-bottom: 8px;
}
.seed-reviews-toolbar-left {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}
.seed-reviews-toolbar-right {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}
.seed-reviews-badge {
  font-size: 12px;
  background: #eef2ff;
  color: #374151;
  border-radius: 999px;
  padding: 2px 10px;
}
.seed-reviews-badge--avg {
  background: #fff7ed;
  color: #c2410c;
}
.seed-reviews-note {
  margin: 0 0 12px;
  font-size: 12px;
  color: #6b7280;
}
.seed-reviews-empty {
  border: 1px dashed #d1d5db;
  border-radius: 8px;
  padding: 24px 16px;
  text-align: center;
  color: #6b7280;
  background: #fff;
}
.seed-reviews-empty i {
  font-size: 28px;
  margin-bottom: 8px;
  display: block;
}
.seed-reviews-collapse {
  border: none;
}
.seed-review-headline {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  width: 100%;
  padding-right: 8px;
}
.seed-review-head {
  display: flex;
  align-items: center;
  gap: 10px;
  flex: 1;
  min-width: 0;
  flex-wrap: wrap;
}
.seed-review-index {
  font-size: 12px;
  font-weight: 700;
  color: #6366f1;
  background: #eef2ff;
  border-radius: 6px;
  padding: 2px 8px;
}
.seed-review-title {
  font-weight: 600;
  color: #111827;
}
.seed-review-stars-inline {
  color: #f59e0b;
  font-size: 13px;
  letter-spacing: 1px;
}
.seed-review-date-inline {
  font-size: 12px;
  color: #6b7280;
}
.seed-review-actions {
  display: flex;
  gap: 4px;
  margin-left: auto;
}
.seed-review-body {
  padding-top: 4px;
}
.seed-review-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}
.seed-star-picker {
  display: flex;
  align-items: center;
  gap: 4px;
}
.seed-star-btn {
  border: none;
  background: transparent;
  font-size: 24px;
  line-height: 1;
  color: #d1d5db;
  cursor: pointer;
  padding: 0;
}
.seed-star-btn.active {
  color: #f59e0b;
}
.seed-star-text {
  margin-left: 8px;
  font-size: 13px;
  color: #374151;
}
.seed-reviews-muted {
  display: block;
  margin-top: 6px;
  color: #6b7280;
  font-size: 12px;
}
@media (max-width: 768px) {
  .seed-review-grid {
    grid-template-columns: 1fr;
  }
}
</style>
