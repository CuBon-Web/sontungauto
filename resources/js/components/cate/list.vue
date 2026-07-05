<template>
  <div>
    <div class="row">
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title" @click="listCategory">Danh sách danh mục</h4>
            <p class="card-description">Thêm mới hoặc sửa chửa danh mục sản phẩm</p>
            <p v-if="!keyword" class="text-muted category-sort-hint">
              <i class="material-icons category-sort-hint__icon">drag_indicator</i>
              Kéo thả để thay đổi thứ tự hiển thị trên website
            </p>
            <vs-button
              type="gradient"
              style="float:right;"
              :disabled="!$hasPermission('product.create')"
              @click="$goIfAllowed('product.create', { name: 'add_category' }, 'Bạn không có quyền thêm mới danh mục sản phẩm.')"
            >Thêm mới</vs-button>
            <vs-input
              icon="search"
              placeholder="Search"
              v-model="keyword"
              @keyup="searchCategory()"
            />

            <!-- Bảng có tbody thật để Sortable hoạt động (vs-table không render tbody) -->
            <div v-if="!keyword" class="vs-component vs-con-table category-sort-table-wrap">
              <div class="con-tablex vs-table--content">
                <div class="vs-con-tbody vs-table--tbody">
                  <table class="vs-table vs-table--tbody-table">
                    <thead class="vs-table--thead">
                      <tr>
                        <th class="category-drag-col"></th>
                        <th><div class="vs-table-text">ID</div></th>
                        <th><div class="vs-table-text">Tên</div></th>
                        <th><div class="vs-table-text">Avatar</div></th>
                        <th><div class="vs-table-text">Title</div></th>
                        <th><div class="vs-table-text">Hành động</div></th>
                      </tr>
                    </thead>
                    <tbody ref="sortableBody">
                      <tr
                        v-for="tr in list"
                        :key="tr.id"
                        class="tr-values vs-table--tr"
                      >
                        <td class="td vs-table--td category-drag-col">
                          <span class="category-drag-handle" title="Kéo để sắp xếp">
                            <i class="material-icons">drag_indicator</i>
                          </span>
                        </td>
                        <td class="td vs-table--td"><span>{{ tr.id }}</span></td>
                        <td class="td vs-table--td"><span>{{ categoryName(tr) }}</span></td>
                        <td class="td vs-table--td">
                          <span><vs-avatar size="70px" :src="tr.avatar" /></span>
                        </td>
                        <td class="td vs-table--td"><span>{{ tr.path }}</span></td>
                        <td class="td vs-table--td">
                          <span>
                            <router-link :to="{name:'edit_category',params:{id:tr.id}}">
                              <vs-button vs-type="gradient" size="lagre" color="success" icon="edit"></vs-button>
                            </router-link>
                            <vs-button vs-type="gradient" size="lagre" color="red" icon="delete_forever" @click="confirmDestroy(tr.id)"></vs-button>
                          </span>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <vs-table v-else max-items="5" pagination :data="list">
              <template slot="thead">
                <vs-th>ID</vs-th>
                <vs-th>Tên</vs-th>
                <vs-th>Avatar</vs-th>
                <vs-th>Title</vs-th>
                <vs-th>Hành động</vs-th>
              </template>
              <template slot-scope="{data}">
                <vs-tr :key="tr.id" v-for="tr in data">
                  <vs-td :data="tr.id">{{ tr.id }}</vs-td>
                  <vs-td :data="tr.name">{{ categoryName(tr) }}</vs-td>
                  <vs-td :data="tr.id">
                    <vs-avatar size="70px" :src="tr.avatar" />
                  </vs-td>
                  <vs-td :data="tr.id">{{ tr.path }}</vs-td>
                  <vs-td :data="tr.id">
                    <router-link :to="{name:'edit_category',params:{id:tr.id}}">
                      <vs-button vs-type="gradient" size="lagre" color="success" icon="edit"></vs-button>
                    </router-link>
                    <vs-button vs-type="gradient" size="lagre" color="red" icon="delete_forever" @click="confirmDestroy(tr.id)"></vs-button>
                  </vs-td>
                </vs-tr>
              </template>
            </vs-table>
          </div>
        </div>
      </div>
    </div>
    <vs-popup style="width:100%;" title="Thêm mới danh mục" :active.sync="popupActivo">
      <ModalAdd @closePopup="closePop($event)" />
    </vs-popup>
  </div>
</template>

<script>
import Sortable from "sortablejs";
import ModalAdd from "../../components/layouts/modal/category/add";
import { mapActions } from "vuex";

export default {
  data: () => ({
    keyword: "",
    popupActivo: false,
    list: [],
    timer: 0,
    id_item: "",
    sortableInstance: null,
    savingOrder: false,
  }),
  components: {
    ModalAdd,
  },
  watch: {
    list() {
      this.scheduleSortableInit();
    },
    keyword(val) {
      if (val) {
        this.destroySortable();
      } else {
        this.scheduleSortableInit();
      }
    },
  },
  methods: {
    ...mapActions(["listCate", "destroyCate", "loadings", "reorderCate"]),
    categoryName(tr) {
      try {
        return JSON.parse(tr.name)[0].content;
      } catch (e) {
        return tr.name || "";
      }
    },
    closePop(event) {
      this.listCategory();
      this.popupActivo = event;
    },
    listCategory() {
      this.loadings(true);
      this.listCate({ keyword: this.keyword })
        .then(response => {
          this.loadings(false);
          this.list = response.data || [];
        });
    },
    searchCategory() {
      if (this.timer) {
        clearTimeout(this.timer);
        this.timer = null;
      }
      this.timer = setTimeout(() => {
        this.listCate({ keyword: this.keyword })
          .then(response => {
            this.list = response.data || [];
          });
      }, 800);
    },
    destroy() {
      this.loadings(true);
      this.destroyCate({ id: this.id_item })
        .then(() => {
          this.listCategory();
          this.loadings(false);
          this.$success("Xóa danh mục thành công");
        });
    },
    confirmDestroy(id) {
      this.id_item = id;
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Bạn có chắc chắn",
        text: "Xóa danh mục này",
        accept: this.destroy,
      });
    },
    scheduleSortableInit() {
      this.$nextTick(() => {
        this.$nextTick(() => this.initSortable());
      });
    },
    initSortable() {
      this.destroySortable();
      if (this.keyword || !this.list.length) {
        return;
      }
      const tbody = this.$refs.sortableBody;
      if (!tbody) {
        return;
      }
      this.sortableInstance = Sortable.create(tbody, {
        handle: ".category-drag-handle",
        animation: 150,
        ghostClass: "category-sortable-ghost",
        draggable: "tr",
        onEnd: (evt) => {
          if (evt.oldIndex === evt.newIndex || this.savingOrder) {
            return;
          }
          const moved = this.list.splice(evt.oldIndex, 1)[0];
          this.list.splice(evt.newIndex, 0, moved);
          this.saveOrder();
        },
      });
    },
    destroySortable() {
      if (this.sortableInstance) {
        this.sortableInstance.destroy();
        this.sortableInstance = null;
      }
    },
    saveOrder() {
      this.savingOrder = true;
      this.reorderCate({ ids: this.list.map(item => item.id) })
        .then(() => {
          this.savingOrder = false;
          this.$success("Cập nhật thứ tự hiển thị thành công");
        })
        .catch(() => {
          this.savingOrder = false;
          this.listCategory();
          this.$error("Không thể cập nhật thứ tự hiển thị");
        });
    },
  },
  mounted() {
    this.listCategory();
  },
  beforeDestroy() {
    this.destroySortable();
  },
};
</script>

<style>
.category-sort-hint {
  display: flex;
  align-items: center;
  gap: 4px;
  margin-bottom: 12px;
  font-size: 13px;
}
.category-sort-hint__icon {
  font-size: 18px;
}
.category-sort-table-wrap {
  margin-top: 12px;
}
.category-drag-col {
  width: 44px;
  text-align: center;
}
.category-drag-handle {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: grab;
  color: #888;
  user-select: none;
  touch-action: none;
}
.category-drag-handle:active {
  cursor: grabbing;
}
.category-sortable-ghost {
  opacity: 0.45;
  background: #f0f4ff;
}
.category-sort-table-wrap .vs-table--td > span {
  display: inline-flex;
  align-items: center;
  gap: 6px;
}
</style>
