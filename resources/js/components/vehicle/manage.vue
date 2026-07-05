<template>
  <div>
    <h3 class="page-title">Quản lý xe (Hãng / Dòng / Năm)</h3>
    <div class="row">
      <!-- Hãng xe -->
      <div class="col-md-4 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Hãng xe</h4>
            <div class="row align-items-center mb-2" v-for="(item, key) in makes" :key="'mk' + key">
              <div class="col-8">
                <vs-input type="text" v-model="item.name" placeholder="Tên hãng xe" class="w-100" />
              </div>
              <div class="col-4 d-flex">
                <vs-button color="primary" size="small" icon="save" @click="saveMake(item)"></vs-button>
                <vs-button color="danger" size="small" icon="delete" class="ml-1" @click="removeMake(item, key)"></vs-button>
              </div>
            </div>
            <vs-button color="success" class="mt-2" @click="addMake">+ Thêm hãng</vs-button>
          </div>
        </div>
      </div>

      <!-- Dòng xe -->
      <div class="col-md-4 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Dòng xe</h4>
            <div class="row align-items-center mb-2" v-for="(item, key) in models" :key="'md' + key">
              <div class="col-5">
                <vs-input type="text" v-model="item.name" placeholder="Tên dòng xe" class="w-100" />
              </div>
              <div class="col-4">
                <vs-select v-model="item.make_id" placeholder="Hãng" class="w-100">
                  <vs-select-item :value="mk.id" :text="mk.name" v-for="(mk, i) in makes" :key="'mksel' + i" />
                </vs-select>
              </div>
              <div class="col-3 d-flex">
                <vs-button color="primary" size="small" icon="save" @click="saveModel(item)"></vs-button>
                <vs-button color="danger" size="small" icon="delete" class="ml-1" @click="removeModel(item, key)"></vs-button>
              </div>
            </div>
            <vs-button color="success" class="mt-2" @click="addModel">+ Thêm dòng</vs-button>
          </div>
        </div>
      </div>

      <!-- Năm -->
      <div class="col-md-4 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Năm</h4>
            <div class="row align-items-center mb-2" v-for="(item, key) in years" :key="'yr' + key">
              <div class="col-8">
                <vs-input type="number" v-model="item.year" placeholder="Năm (vd 2026)" class="w-100" />
              </div>
              <div class="col-4 d-flex">
                <vs-button color="primary" size="small" icon="save" @click="saveYear(item)"></vs-button>
                <vs-button color="danger" size="small" icon="delete" class="ml-1" @click="removeYear(item, key)"></vs-button>
              </div>
            </div>
            <vs-button color="success" class="mt-2" @click="addYear">+ Thêm năm</vs-button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { mapActions } from "vuex";
export default {
  name: "vehicle-manage",
  data() {
    return {
      makes: [],
      models: [],
      years: [],
    };
  },
  methods: {
    ...mapActions([
      "loadings",
      "listVehicleMakes",
      "saveVehicleMake",
      "deleteVehicleMake",
      "listVehicleModels",
      "saveVehicleModel",
      "deleteVehicleModel",
      "listVehicleYears",
      "saveVehicleYear",
      "deleteVehicleYear",
    ]),
    loadAll() {
      this.listVehicleMakes().then((res) => {
        this.makes = res.data;
      });
      this.listVehicleModels().then((res) => {
        this.models = res.data;
      });
      this.listVehicleYears().then((res) => {
        this.years = res.data;
      });
    },
    /* Makes */
    addMake() {
      this.makes.push({ id: null, name: "", status: 1, sort_order: 0 });
    },
    saveMake(item) {
      if (!item.name) {
        this.$error("Nhập tên hãng xe");
        return;
      }
      this.loadings(true);
      this.saveVehicleMake(item).then((res) => {
        this.loadings(false);
        item.id = res.data.id;
        this.$success("Lưu hãng xe thành công");
      }).catch(() => {
        this.loadings(false);
        this.$error("Lưu thất bại");
      });
    },
    removeMake(item, key) {
      if (!item.id) {
        this.makes.splice(key, 1);
        return;
      }
      this.loadings(true);
      this.deleteVehicleMake({ id: item.id }).then(() => {
        this.loadings(false);
        this.makes.splice(key, 1);
        this.$success("Đã xóa");
      });
    },
    /* Models */
    addModel() {
      this.models.push({ id: null, make_id: "", name: "", status: 1, sort_order: 0 });
    },
    saveModel(item) {
      if (!item.name) {
        this.$error("Nhập tên dòng xe");
        return;
      }
      if (!item.make_id) {
        this.$error("Chọn hãng xe cho dòng xe");
        return;
      }
      this.loadings(true);
      this.saveVehicleModel(item).then((res) => {
        this.loadings(false);
        item.id = res.data.id;
        this.$success("Lưu dòng xe thành công");
      }).catch(() => {
        this.loadings(false);
        this.$error("Lưu thất bại");
      });
    },
    removeModel(item, key) {
      if (!item.id) {
        this.models.splice(key, 1);
        return;
      }
      this.loadings(true);
      this.deleteVehicleModel({ id: item.id }).then(() => {
        this.loadings(false);
        this.models.splice(key, 1);
        this.$success("Đã xóa");
      });
    },
    /* Years */
    addYear() {
      this.years.push({ id: null, year: "", status: 1 });
    },
    saveYear(item) {
      if (!item.year) {
        this.$error("Nhập năm");
        return;
      }
      this.loadings(true);
      this.saveVehicleYear(item).then((res) => {
        this.loadings(false);
        item.id = res.data.id;
        this.$success("Lưu năm thành công");
      }).catch(() => {
        this.loadings(false);
        this.$error("Lưu thất bại");
      });
    },
    removeYear(item, key) {
      if (!item.id) {
        this.years.splice(key, 1);
        return;
      }
      this.loadings(true);
      this.deleteVehicleYear({ id: item.id }).then(() => {
        this.loadings(false);
        this.years.splice(key, 1);
        this.$success("Đã xóa");
      });
    },
  },
  mounted() {
    this.loadAll();
  },
};
</script>
