<template>
  <div class="product-videos-editor">
    <div class="product-videos-toolbar">
      <div class="product-videos-toolbar-left">
        <strong>Video sản phẩm</strong>
        <span class="product-videos-badge">{{ localVideos.length }} video</span>
      </div>
      <el-button size="small" type="primary" plain @click="addVideo">+ Thêm video</el-button>
    </div>

    <p class="product-videos-note">
      Thêm link YouTube cho sản phẩm. Video sẽ hiển thị tại tab Video trên trang chi tiết.
    </p>

    <div v-if="!localVideos.length" class="product-videos-empty">
      <i class="el-icon-video-camera"></i>
      <p>Chưa có video. Bấm <strong>Thêm video</strong> và dán link YouTube.</p>
    </div>

    <div v-else class="product-videos-list">
      <div
        v-for="(video, index) in localVideos"
        :key="video._key"
        class="product-video-row"
      >
        <div class="product-video-index">#{{ index + 1 }}</div>
        <div class="product-video-fields">
          <div class="form-group">
            <label>Tiêu đề (tuỳ chọn)</label>
            <vs-input
              class="w-100"
              v-model="video.title"
              placeholder="VD: Hướng dẫn lắp đặt"
            />
          </div>
          <div class="form-group">
            <label>Link YouTube</label>
            <vs-input
              class="w-100"
              v-model="video.link"
              placeholder="https://www.youtube.com/watch?v=..."
            />
            <p v-if="video.link && !isValidYoutube(video.link)" class="product-video-error">
              Link YouTube không hợp lệ
            </p>
          </div>
        </div>
        <div class="product-video-actions">
          <el-button
            size="mini"
            circle
            icon="el-icon-document-copy"
            title="Nhân bản"
            @click="duplicateVideo(index)"
          />
          <el-button
            size="mini"
            circle
            type="danger"
            icon="el-icon-delete"
            title="Xóa"
            @click="removeVideo(index)"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
function createEmptyProductVideo() {
  return {
    _key: `pv-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`,
    title: "",
    link: ""
  };
}

function extractYoutubeId(url) {
  if (!url) return "";
  const match = String(url).match(
    /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/
  );
  return match ? match[1] : "";
}

export function normalizeProductVideos(videos) {
  if (!Array.isArray(videos)) return [];
  return videos
    .map((item) => ({
      title: String(item.title || "").trim(),
      link: String(item.link || "").trim()
    }))
    .filter((item) => item.link && extractYoutubeId(item.link));
}

export function parseProductVideos(raw) {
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
  return normalizeProductVideos(parsed).map((item) => ({
    ...createEmptyProductVideo(),
    ...item
  }));
}

export default {
  name: "product-videos-editor",
  props: {
    value: {
      type: Array,
      default: () => []
    }
  },
  computed: {
    localVideos: {
      get() {
        return Array.isArray(this.value) ? this.value : [];
      },
      set(next) {
        this.$emit("input", next);
      }
    }
  },
  methods: {
    emitVideos(next) {
      this.$emit("input", next);
    },
    isValidYoutube(url) {
      return !!extractYoutubeId(url);
    },
    addVideo() {
      const next = [...this.localVideos, createEmptyProductVideo()];
      this.emitVideos(next);
    },
    duplicateVideo(index) {
      const source = this.localVideos[index];
      if (!source) return;
      const copy = {
        ...createEmptyProductVideo(),
        title: source.title,
        link: source.link
      };
      const next = [...this.localVideos];
      next.splice(index + 1, 0, copy);
      this.emitVideos(next);
    },
    removeVideo(index) {
      this.emitVideos(this.localVideos.filter((_, i) => i !== index));
    }
  }
};
</script>

<style scoped>
.product-videos-editor {
  margin-bottom: 16px;
}
.product-videos-toolbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  margin-bottom: 8px;
}
.product-videos-toolbar-left {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}
.product-videos-badge {
  font-size: 12px;
  background: #eef2ff;
  color: #374151;
  border-radius: 999px;
  padding: 2px 10px;
}
.product-videos-note {
  margin: 0 0 12px;
  font-size: 12px;
  color: #6b7280;
}
.product-videos-empty {
  border: 1px dashed #d1d5db;
  border-radius: 8px;
  padding: 24px 16px;
  text-align: center;
  color: #6b7280;
  background: #fff;
}
.product-videos-empty i {
  font-size: 28px;
  margin-bottom: 8px;
  display: block;
}
.product-videos-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.product-video-row {
  display: flex;
  gap: 12px;
  align-items: flex-start;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 12px;
  background: #fff;
}
.product-video-index {
  font-size: 12px;
  font-weight: 700;
  color: #6366f1;
  background: #eef2ff;
  border-radius: 6px;
  padding: 4px 8px;
  flex-shrink: 0;
  margin-top: 28px;
}
.product-video-fields {
  flex: 1;
  min-width: 0;
}
.product-video-actions {
  display: flex;
  gap: 4px;
  flex-shrink: 0;
  margin-top: 28px;
}
.product-video-error {
  margin: 4px 0 0;
  font-size: 12px;
  color: #dc2626;
}
</style>
