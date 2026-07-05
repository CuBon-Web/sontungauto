<template>
  <div>
    <h3 class="page-title">Quản lý khối giới thiệu (Feature Showcase)</h3>
    <div class="row">
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <div class="row mb-4 pb-4 border-bottom" v-for="(item, key) in objData" :key="'fs' + key">
              <div class="col-12 d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Khối #{{ key + 1 }}</h5>
                <vs-button v-if="objData.length > 1" color="danger" size="small" icon="delete" @click="removeBlock(key)"></vs-button>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label>Ảnh</label>
                  <image-upload type="avatar" v-model="item.image" :title="'feature-showcase-' + key"></image-upload>
                </div>
              </div>

              <div class="col-md-8">
                <div class="form-group">
                  <label>Link (URL khi bấm vào ảnh)</label>
                  <vs-input type="text" v-model="item.link" placeholder="https://... hoặc /san-pham" class="w-100" />
                </div>
                <div class="form-group">
                  <label>Tiêu đề trên ảnh</label>
                  <vs-input type="text" v-model="item.image_title" placeholder="Bọc ghế may đo" class="w-100" />
                </div>
                <div class="form-group">
                  <label>Text nút (Shop Now)</label>
                  <vs-input type="text" v-model="item.shop_now_text" placeholder="Mua ngay" class="w-100" />
                </div>
                <div class="form-group">
                  <label>Tiêu đề khối nội dung</label>
                  <vs-input type="text" v-model="item.section_title" placeholder="BỌC GHẾ VỪA KHÍT. BỀN LÂU." class="w-100" />
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Vị trí ảnh</label>
                      <vs-select v-model="item.layout" class="w-100">
                        <vs-select-item value="left" text="Ảnh bên trái" />
                        <vs-select-item value="right" text="Ảnh bên phải" />
                      </vs-select>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Thứ tự</label>
                      <vs-input type="number" v-model="item.sort_order" class="w-100" />
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Trạng thái</label>
                      <vs-select v-model="item.status" class="w-100">
                        <vs-select-item :value="1" text="Hiện" />
                        <vs-select-item :value="0" text="Ẩn" />
                      </vs-select>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mt-2 mb-3">
                  <h6 class="mb-0">Danh sách tính năng</h6>
                  <vs-button color="success" size="small" @click="addFeature(key)">+ Thêm tính năng</vs-button>
                </div>
                <div class="row mb-3 align-items-end border-bottom pb-3" v-for="(feat, fKey) in item.features" :key="'feat' + key + '-' + fKey">
                  <div class="col-md-2">
                    <label>Icon (ảnh)</label>
                    <div class="feat-icon-upload">
                      <image-upload type="avatar" v-model="feat.image" :title="'feature-icon-' + key + '-' + fKey"></image-upload>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <label>Tiêu đề</label>
                    <vs-input type="text" v-model="feat.title" class="w-100" />
                  </div>
                  <div class="col-md-5">
                    <label>Mô tả</label>
                    <vs-input type="text" v-model="feat.description" class="w-100" />
                  </div>
                  <div class="col-md-1 d-flex justify-content-end">
                    <vs-button
                      v-if="item.features.length > 1"
                      color="danger"
                      size="small"
                      icon="delete"
                      @click="removeFeature(key, fKey)"
                    ></vs-button>
                  </div>
                </div>
              </div>
            </div>

            <vs-button color="primary" @click="saveAll">Lưu tất cả</vs-button>
            <vs-button color="success" class="ml-2" @click="addBlock">Thêm khối</vs-button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { mapActions } from "vuex";

const defaultFeatures = () => ([
  { title: "Thiết kế may đo", description: "Cắt may vừa khít theo đúng dòng xe của bạn.", image: "" },
  { title: "Êm ái khi lái", description: "Mút memory foam cao cấp, hỗ trợ tựa lưng.", image: "" },
  { title: "Chống thấm & trầy xước", description: "Bảo vệ khỏi thú cưng, đổ tràn, bụi bẩn hằng ngày.", image: "" },
  { title: "Lắp đặt dễ dàng", description: "Không cần dụng cụ, tự lắp trong vài phút.", image: "" },
]);

const emptyFeature = () => ({
  title: "",
  description: "",
  image: "",
});

const emptyBlock = (sortOrder = 1) => ({
  id: null,
  image: "",
  link: "",
  image_title: "",
  shop_now_text: "Mua ngay",
  section_title: "",
  layout: "left",
  sort_order: sortOrder,
  status: 1,
  features: defaultFeatures(),
});

export default {
  name: "feature-showcase-manage",
  data() {
    return {
      objData: [emptyBlock(1)],
    };
  },
  methods: {
    ...mapActions(["loadings", "listFeatureShowcase", "saveFeatureShowcase"]),
    normalizeFeatures(features) {
      const list = Array.isArray(features) ? features : [];
      const normalized = list.map((f) => ({
        title: f.title || "",
        description: f.description || "",
        image: f.image || "",
      }));
      return normalized.length ? normalized : [emptyFeature()];
    },
    normalizeItem(item, index) {
      return {
        id: item.id || null,
        image: item.image || "",
        link: item.link || "",
        image_title: item.image_title || "",
        shop_now_text: item.shop_now_text || "Mua ngay",
        section_title: item.section_title || "",
        layout: item.layout === "right" ? "right" : "left",
        sort_order: item.sort_order != null ? parseInt(item.sort_order, 10) : index + 1,
        status: item.status != null ? parseInt(item.status, 10) : 1,
        features: this.normalizeFeatures(item.features),
      };
    },
    loadList() {
      this.loadings(true);
      this.listFeatureShowcase()
        .then((response) => {
          this.loadings(false);
          const rows = response.data || [];
          if (rows.length) {
            this.objData = rows.map((item, index) => this.normalizeItem(item, index));
          } else {
            this.objData = [emptyBlock(1)];
          }
        })
        .catch(() => {
          this.loadings(false);
        });
    },
    saveAll() {
      this.loadings(true);
      const payload = this.objData.map((item, index) => this.normalizeItem(item, index));
      this.saveFeatureShowcase({ data: payload })
        .then((response) => {
          this.loadings(false);
          const rows = response.data || [];
          if (rows.length) {
            this.objData = rows.map((item, index) => this.normalizeItem(item, index));
          }
          this.$success("Lưu thành công");
        })
        .catch(() => {
          this.loadings(false);
          this.$error("Lưu thất bại");
        });
    },
    addBlock() {
      this.objData.push(emptyBlock(this.objData.length + 1));
    },
    removeBlock(index) {
      this.objData.splice(index, 1);
    },
    addFeature(blockIndex) {
      this.objData[blockIndex].features.push(emptyFeature());
    },
    removeFeature(blockIndex, featIndex) {
      if (this.objData[blockIndex].features.length <= 1) {
        this.$error("Cần ít nhất 1 tính năng");
        return;
      }
      this.objData[blockIndex].features.splice(featIndex, 1);
    },
  },
  mounted() {
    this.loadList();
  },
};
</script>

<style>
.feat-icon-upload .avatar,
.feat-icon-upload .avatar .el-upload {
  width: 70px !important;
  height: 70px !important;
}
.feat-icon-upload .avatar img {
  width: 70px !important;
  height: 70px !important;
  object-fit: contain;
}
.feat-icon-upload .avatar .avatar-uploader-icon {
  width: 70px;
  height: 70px;
  line-height: 70px;
  font-size: 20px;
}
</style>
