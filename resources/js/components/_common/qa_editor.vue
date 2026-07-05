<template>
  <div class="qa-editor">
    <div class="qa-toolbar">
      <div class="qa-toolbar-left">
        <strong>FAQ / Q&amp;A</strong>
        <span class="qa-badge">{{ items.length }} câu hỏi</span>
      </div>
      <div class="qa-toolbar-right">
        <el-button size="small" plain native-type="button" @click="addSampleItems">+ Mẫu nhanh</el-button>
        <el-button size="small" type="primary" plain native-type="button" @click="addItem">+ Thêm câu hỏi</el-button>
      </div>
    </div>

    <p class="qa-note">
      Thêm câu hỏi thường gặp cho sản phẩm. Nội dung sẽ hiển thị tại tab Q&amp;A trên trang chi tiết.
    </p>

    <div v-if="!items.length" class="qa-empty">
      <i class="el-icon-question"></i>
      <p>Chưa có FAQ. Bấm <strong>Thêm câu hỏi</strong> hoặc <strong>Mẫu nhanh</strong> để bắt đầu.</p>
    </div>

    <div v-else class="qa-list">
      <div v-for="(item, index) in items" :key="item._key" class="qa-row">
        <div class="qa-index">#{{ index + 1 }}</div>
        <div class="qa-fields">
          <div class="form-group">
            <label>Câu hỏi</label>
            <vs-input
              class="w-100"
              v-model="item.question"
              placeholder="VD: Sản phẩm có bảo hành bao lâu?"
            />
          </div>
          <div class="form-group">
            <label>Câu trả lời</label>
            <vs-textarea
              class="w-100"
              v-model="item.answer"
              rows="4"
              placeholder="Nhập câu trả lời chi tiết..."
            />
          </div>
        </div>
        <div class="qa-actions">
          <el-button
            size="mini"
            circle
            icon="el-icon-arrow-up"
            title="Lên"
            native-type="button"
            :disabled="index === 0"
            @click="moveItem(index, -1)"
          />
          <el-button
            size="mini"
            circle
            icon="el-icon-arrow-down"
            title="Xuống"
            native-type="button"
            :disabled="index === items.length - 1"
            @click="moveItem(index, 1)"
          />
          <el-button
            size="mini"
            circle
            icon="el-icon-document-copy"
            title="Nhân bản"
            native-type="button"
            @click="duplicateItem(index)"
          />
          <el-button
            size="mini"
            circle
            type="danger"
            icon="el-icon-delete"
            title="Xóa"
            native-type="button"
            @click="removeItem(index)"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
let qaKeySeq = 0;

function createEmptyQaItem() {
  qaKeySeq += 1;
  return {
    _key: `qa-${qaKeySeq}-${Date.now()}`,
    question: "",
    answer: ""
  };
}

function cloneQaItems(list) {
  if (!Array.isArray(list)) return [];
  return list.map((item) => ({
    _key: item._key || createEmptyQaItem()._key,
    question: String(item.question || ""),
    answer: String(item.answer || "")
  }));
}

export function normalizeProductQa(items) {
  if (!Array.isArray(items)) return [];
  return items
    .map((item) => ({
      question: String(item.question || "").trim(),
      answer: String(item.answer || "").trim()
    }))
    .filter((item) => item.question || item.answer);
}

export function parseProductQa(raw) {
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
  return normalizeProductQa(parsed).map((item) => ({
    ...createEmptyQaItem(),
    ...item
  }));
}

export default {
  name: "qa-editor",
  props: {
    value: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      items: cloneQaItems(this.value),
      syncingFromParent: false
    };
  },
  watch: {
    value: {
      deep: true,
      handler(next) {
        const cloned = cloneQaItems(next);
        if (JSON.stringify(cloned) !== JSON.stringify(this.items)) {
          this.syncingFromParent = true;
          this.items = cloned;
          this.$nextTick(() => {
            this.syncingFromParent = false;
          });
        }
      }
    },
    items: {
      deep: true,
      handler(next) {
        if (this.syncingFromParent) return;
        this.$emit("input", next.map((item) => ({
          _key: item._key,
          question: item.question,
          answer: item.answer
        })));
      }
    }
  },
  methods: {
    syncItems(next) {
      this.items = next;
    },
    addItem() {
      this.syncItems([...this.items, createEmptyQaItem()]);
    },
    addSampleItems() {
      const samples = [
        {
          question: "Sản phẩm có bảo hành không?",
          answer: "Có. Sản phẩm được bảo hành theo chính sách của shop. Vui lòng giữ hóa đơn và tem bảo hành khi cần hỗ trợ."
        },
        {
          question: "Thời gian giao hàng bao lâu?",
          answer: "Đơn nội thành thường giao trong 1-2 ngày làm việc. Khu vực tỉnh xa có thể từ 2-5 ngày tùy đơn vị vận chuyển."
        },
        {
          question: "Có hỗ trợ lắp đặt tại shop không?",
          answer: "Shop hỗ trợ tư vấn và lắp đặt tại xưởng. Bạn có thể liên hệ hotline để đặt lịch trước khi đến."
        }
      ];
      this.syncItems([
        ...this.items,
        ...samples.map((item) => ({
          ...createEmptyQaItem(),
          ...item
        }))
      ]);
    },
    duplicateItem(index) {
      const source = this.items[index];
      if (!source) return;
      const copy = {
        ...createEmptyQaItem(),
        question: source.question,
        answer: source.answer
      };
      const next = [...this.items];
      next.splice(index + 1, 0, copy);
      this.syncItems(next);
    },
    removeItem(index) {
      this.syncItems(this.items.filter((_, i) => i !== index));
    },
    moveItem(index, direction) {
      const target = index + direction;
      if (target < 0 || target >= this.items.length) return;
      const next = [...this.items];
      const [moved] = next.splice(index, 1);
      next.splice(target, 0, moved);
      this.syncItems(next);
    }
  }
};
</script>

<style scoped>
.qa-editor {
  margin-bottom: 16px;
}
.qa-toolbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  margin-bottom: 8px;
}
.qa-toolbar-left,
.qa-toolbar-right {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}
.qa-badge {
  font-size: 12px;
  background: #ecfdf5;
  color: #047857;
  border-radius: 999px;
  padding: 2px 10px;
}
.qa-note {
  margin: 0 0 12px;
  font-size: 12px;
  color: #6b7280;
}
.qa-empty {
  border: 1px dashed #d1d5db;
  border-radius: 8px;
  padding: 24px 16px;
  text-align: center;
  color: #6b7280;
  background: #fff;
}
.qa-empty i {
  font-size: 28px;
  margin-bottom: 8px;
  display: block;
}
.qa-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.qa-row {
  display: flex;
  gap: 12px;
  align-items: flex-start;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 12px;
  background: #fff;
}
.qa-index {
  font-size: 12px;
  font-weight: 700;
  color: #059669;
  background: #ecfdf5;
  border-radius: 6px;
  padding: 4px 8px;
  flex-shrink: 0;
  margin-top: 28px;
}
.qa-fields {
  flex: 1;
  min-width: 0;
}
.qa-actions {
  display: flex;
  gap: 4px;
  flex-shrink: 0;
  margin-top: 28px;
}
</style>
