import {HTTP} from '../../core/plugins/http'

export const listVehicleMakes = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/vehicle/makes').then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const saveVehicleMake = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/vehicle/makes/save', opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const deleteVehicleMake = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/vehicle/makes/delete/' + opt.id).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};

export const listVehicleModels = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        let url = '/api/vehicle/models';
        if (opt && opt.make_id) {
            url += '?make_id=' + opt.make_id;
        }
        HTTP.get(url).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const saveVehicleModel = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/vehicle/models/save', opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const deleteVehicleModel = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/vehicle/models/delete/' + opt.id).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};

export const listVehicleYears = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/vehicle/years').then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const saveVehicleYear = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.post('/api/vehicle/years/save', opt).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
export const deleteVehicleYear = ({commit}, opt) => {
    return new Promise((resolve, reject) => {
        HTTP.get('/api/vehicle/years/delete/' + opt.id).then(response => {
            return resolve(response.data);
        }).catch(error => {
            return reject(error);
        })
    });
};
