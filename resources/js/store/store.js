import Vue from 'vue'
import Vuex from 'vuex';

Vue.use(Vuex)

const store = new Vuex.Store({
    state: {
        currentLesson: [],
        menuLessons: [],
        enlist_id: document.getElementById("enlist_id").value,

    },
    mutations: {
        setMenuLessons(state, menu) {
            state.menuLessons = [...menu];

        },
        getLesson(state, enlist_id, enlist_lesson_id) {
            /* axios.get(`${window.location.origin}/`)
            .then(function (response) {
              // handle success
              console.log(response); 
            })*/
        }
    },
    actions: {
        definedEnlistId(context, enlist_id) {
           /*  context.commit('definedEnlistId', enlist_id) */
        },
        getMenuLessons(context) {
            console.log(this.state.enlist_id);
            axios.get(`${window.location.origin}/api/menu/data/${this.state.enlist_id}`)
                .then(function (response) {
                    context.commit('setMenuLessons', response.data)
                })
        },
    }
})
export default store;
