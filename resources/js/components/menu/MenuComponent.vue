<template>
    <div class="accordion accordion-icon accordion-border row" id="accordionExample2">
        <!-- Item -->
        <div class="accordion-item mb-3 col-md-12" v-for="item  in menuLessons" :key="item[0].id">
            <h6 class="accordion-header font-base" id="heading-1">
                <button class="accordion-button fw-bold rounded d-flex collapsed" type="button"
                    data-bs-toggle="collapse" :data-bs-target="'.collapse-'+item[0].id" aria-expanded="true"
                    aria-controls="collapse-1">
                    <span v-if="typeof item[0].name === 'object'" v-html="item[0].name.es"></span>
                    <span v-else v-html="item[0].name.es"></span>
                    <!-- Mark button -->
                    <span class="text-secondary ms-auto pe-4" data-bs-toggle="tooltip" data-bs-placement="top"
                        title="Mark as completed">
                        <i class="bi bi-check-circle-fill"></i>
                    </span>
                </button>
            </h6>

            <div :class="'collapse-'+item[0].id " class=" accordion-collapse collapse row" aria-labelledby="heading-1"
                data-bs-parent="#accordionExample2">
                <div class="accordion-body mt-3 col-md-12">
                    <!-- Course lecture -->
                    <div v-for="lesson in item[1]" :key="'lesson' + lesson.id">
                        <div class="d-inline-flex flex-row justify-content-between align-items-center">
                            <div class="d-inline-flex  align-items-center">
                                <!-- Video button -->
                                <a data-glightbox data-gallery="office-tour"
                                    href="https://www.youtube.com/embed/tXHviS-4ygo" class="icon-md position-relative ">
                                    <img src="assets/images/courses/4by3/01.jpg" class="rounded-1" alt="">
                                    <small class="text-white position-absolute top-50 start-50 translate-middle"><i
                                            class="fas fa-play me-0 "></i></small>
                                </a>

                                <!-- Content -->
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-200px">
                                        <span v-html="lesson.lesson_title"></span>
                                    </a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item"><a href="#" class="text-success">Enviado</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Actions Mark button -->
                            <a href="#" class="p-2 mb-0 text-success" data-bs-toggle="tooltip" data-bs-placement="top"
                                title="Completed">
                                <i class="bi bi-check-circle-fill"></i>
                            </a>
                        </div>
                        <hr>
                    </div>

                    <!-- Course assignment -->
                    <!-- <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                 Video button -
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-fw fa-file-signature fs-5"></i>
                                </a>
                                 Content -
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px">Assignments
                                        1 - Research about marketing</a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">20pts</li>
                                        <li class="nav-item"><a href="#">Submit</a></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        Actions Mark button -
                        <a href="#" class="p-2 mb-0 text-success" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Completed">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>

                    <hr>  Divider -

                     Course slide -
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                Video button -
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-fw fa-file-alt fs-5"></i>
                                </a>
                                Content -
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px"
                                        data-bs-toggle="modal" data-bs-target="#slideModal">
                                        Slide - Digital Marketing
                                    </a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">View</li>
                                        <li class="nav-item">05 Slide</li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                         Actions -
                        <div class="hstack gap-2 align-items-center">
                            Resume button -
                            <a class="btn btn-sm btn-primary mb-0" data-bs-toggle="collapse" href="#addnote-1"
                                role="button" aria-expanded="false">
                                <span class="d-none d-sm-block">Resume</span>
                                <span class="d-sm-none"><i class="bi bi-play-fill"></i></span>
                            </a>

                             Mark button -
                            <a href="#" class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                                title="Mark as Complete">
                                <i class="bi bi-check-circle-fill"></i>
                            </a>
                        </div>
                    </div>

                    <hr>  Divider -

                     Course slide -
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                 Video button -
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-question-circle fa-fw fs-5"></i>
                                </a>
                                 Content -
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px">Quiz
                                        - Digital Marketing</a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">12 April</li>
                                        <li class="nav-item">10 pts</li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                         Actions Mark button -
                        <a href="#" class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div> -->
                </div>
            </div>
        </div>

        <!-- Item -->
        <div class="accordion-item mb-3">
            <h6 class="accordion-header font-base" id="heading-2">
                <button class="accordion-button fw-bold collapsed rounded d-flex" type="button"
                    data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="false"
                    aria-controls="collapse-2">
                    Week 2 -
                    <span class="small ms-2">April 22 - 24</span>
                    <span class="small ms-0 ms-sm-2 d-none d-sm-block">(3 Items)</span>
                </button>
            </h6>
            <div id="collapse-2" class="accordion-collapse collapse" aria-labelledby="heading-2"
                data-bs-parent="#accordionExample2">
                <!-- Accordion body START -->
                <div class="accordion-body mt-3 row">

                    <!-- Course assignment -->
                    <div class="d-flex justify-content-between align-items-center col-md-12">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                <!-- Video button -->
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-fw fa-file-signature fs-5"></i>
                                </a>
                                <!-- Content -->
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px">Assignments
                                        2 - Research about customer life cycle</a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">20pts</li>
                                        <li class="nav-item"><a href="#">Submit</a></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        <!-- Actions Mark button -->
                        <a href="#" class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>

                    <hr> <!-- Divider -->

                    <!-- Course assignment -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                <!-- Video button -->
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-fw fa-file-signature fs-5"></i>
                                </a>
                                <!-- Content -->
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px">Assignments
                                        3 - SEO Optimization</a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">20pts</li>
                                        <li class="nav-item"><a href="#">Submit</a></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        <!-- Actions Mark button -->
                        <a href="#" class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>

                    <hr> <!-- Divider -->

                    <!-- Course slide -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                <!-- Video button -->
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-fw fa-file-alt fs-5"></i>
                                </a>
                                <!-- Content -->
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px"
                                        data-bs-toggle="modal" data-bs-target="#slideModal">
                                        Slide - Type of Marketing
                                    </a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">View</li>
                                        <li class="nav-item">05 Slide</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Mark button -->
                        <a href="#" class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>

                </div>
                <!-- Accordion body END -->
            </div>
        </div>

        <!-- Item -->
        <div class="accordion-item mb-3">
            <h6 class="accordion-header font-base" id="heading-3">
                <button class="accordion-button fw-bold collapsed rounded d-flex" type="button"
                    data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false"
                    aria-controls="collapse-3">
                    Week 3 -
                    <span class="small ms-2">April 28 - May 05</span>
                    <span class="small ms-0 ms-sm-2 d-none d-sm-block">(3 Items)</span>
                </button>
            </h6>
            <div id="collapse-3" class="accordion-collapse collapse" aria-labelledby="heading-3"
                data-bs-parent="#accordionExample2">
                <!-- Accordion body START -->
                <div class="accordion-body mt-3">

                    <!-- Course assignment -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                <!-- Video button -->
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-fw fa-file-signature fs-5"></i>
                                </a>
                                <!-- Content -->
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px">Assignments
                                        2 - Research about customer life cycle</a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">20pts</li>
                                        <li class="nav-item"><a href="#">Submit</a></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        <!-- Actions Mark button -->
                        <a href="#" class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>

                    <hr> <!-- Divider -->

                    <!-- Course assignment -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                <!-- Video button -->
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-fw fa-file-signature fs-5"></i>
                                </a>
                                <!-- Content -->
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px">Assignments
                                        3 - SEO Optimization</a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">20pts</li>
                                        <li class="nav-item"><a href="#">Submit</a></li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        <!-- Actions Mark button -->
                        <a href="#" class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>

                    <hr> <!-- Divider -->

                    <!-- Course slide -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                <!-- Video button -->
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-fw fa-file-alt fs-5"></i>
                                </a>
                                <!-- Content -->
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px"
                                        data-bs-toggle="modal" data-bs-target="#slideModal">
                                        Slide - Type of Marketing
                                    </a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">View</li>
                                        <li class="nav-item">05 Slide</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Mark button -->
                        <a href="#" class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>

                </div>
                <!-- Accordion body END -->
            </div>
        </div>

        <!-- Item -->
        <div class="accordion-item mb-3">
            <h6 class="accordion-header font-base" id="heading-4">
                <button class="accordion-button fw-bold rounded d-flex collapsed" type="button"
                    data-bs-toggle="collapse" data-bs-target="#collapse-4" aria-expanded="false"
                    aria-controls="collapse-4">
                    Week 4 -
                    <span class="small ms-2">May 08 - 15</span>
                    <span class="small ms-0 ms-sm-2 d-none d-sm-block">(4 Items)</span>
                </button>
            </h6>

            <div id="collapse-4" class="accordion-collapse collapse" aria-labelledby="heading-4"
                data-bs-parent="#accordionExample2">
                <div class="accordion-body mt-3">
                    <!-- Course lecture -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <!-- Video button -->
                            <a data-glightbox data-gallery="office-tour"
                                href="https://www.youtube.com/embed/tXHviS-4ygo" class="icon-md position-relative">
                                <img src="assets/images/courses/4by3/01.jpg" class="rounded-1" alt="">
                                <small class="text-white position-absolute top-50 start-50 translate-middle"><i
                                        class="fas fa-play me-0 "></i></small>
                            </a>

                            <!-- Content -->
                            <div class="ms-3">
                                <a href="#"
                                    class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px">
                                    What is Digital Marketing What is Digital Marketing</a>
                                <ul class="nav nav-divider small mb-0">
                                    <li class="nav-item">15m 10s</li>
                                    <li class="nav-item">20pts</li>
                                    <li class="nav-item"><a href="#">Submit</a></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Actions Mark button -->
                        <a class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>

                    <hr> <!-- Divider -->

                    <!-- Course lecture -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <!-- Video button -->
                            <a data-glightbox data-gallery="office-tour"
                                href="https://www.youtube.com/embed/tXHviS-4ygo" class="icon-md position-relative">
                                <img src="assets/images/courses/4by3/01.jpg" class="rounded-1" alt="">
                                <small class="text-white position-absolute top-50 start-50 translate-middle"><i
                                        class="fas fa-play me-0 "></i></small>
                            </a>

                            <!-- Content -->
                            <div class="ms-3">
                                <a href="#"
                                    class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px">
                                    Measuring SEO Effectiveness</a>
                                <ul class="nav nav-divider small mb-0">
                                    <li class="nav-item">30m 10s</li>
                                    <li class="nav-item">20pts</li>
                                    <li class="nav-item"><a href="#">Submit</a></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Actions Mark button -->
                        <a class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>

                    <hr> <!-- Divider -->

                    <!-- Course lecture -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <!-- Video button -->
                            <a data-glightbox data-gallery="office-tour"
                                href="https://www.youtube.com/embed/tXHviS-4ygo" class="icon-md position-relative">
                                <img src="assets/images/courses/4by3/01.jpg" class="rounded-1" alt="">
                                <small class="text-white position-absolute top-50 start-50 translate-middle"><i
                                        class="fas fa-play me-0 "></i></small>
                            </a>

                            <!-- Content -->
                            <div class="ms-3">
                                <a href="#"
                                    class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px">
                                    Keywords in Blog and Articles</a>
                                <ul class="nav nav-divider small mb-0">
                                    <li class="nav-item">30m 10s</li>
                                    <li class="nav-item">20pts</li>
                                    <li class="nav-item"><a href="#">Submit</a></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Actions Mark button -->
                        <a class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>

                    <hr> <!-- Divider -->

                    <!-- Course slide -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                <!-- Video button -->
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-fw fa-file-alt fs-5"></i>
                                </a>
                                <!-- Content -->
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px"
                                        data-bs-toggle="modal" data-bs-target="#slideModal">
                                        Slide - Digital Marketing
                                    </a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">View</li>
                                        <li class="nav-item">05 Slide</li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        <!-- Mark button -->
                        <a href="#" class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>

                    <hr> <!-- Divider -->

                    <!-- Course slide -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="position-relative d-flex align-items-center">
                            <div class="d-flex align-items-center">
                                <!-- Video button -->
                                <a href="#" class="icon-md mb-0 position-static flex-shrink-0 text-body">
                                    <i class="fas fa-question-circle fa-fw fs-5"></i>
                                </a>
                                <!-- Content -->
                                <div class="ms-3">
                                    <a href="#"
                                        class="d-inline-block text-truncate mb-0 h6 fw-normal w-100px w-sm-200px w-md-400px">Quiz
                                        - Digital Marketing</a>
                                    <ul class="nav nav-divider small mb-0">
                                        <li class="nav-item">12 April</li>
                                        <li class="nav-item">10 pts</li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        <!-- Actions Mark button -->
                        <a href="#" class="p-2 mb-0 text-secondary" data-bs-toggle="tooltip" data-bs-placement="top"
                            title="Mark as Complete">
                            <i class="bi bi-check-circle-fill"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { mapMutations, mapState } from 'vuex';

export default {
    name: 'menuComponent',
    data() {
        return {

        }
    },
    mounted() {
        this.$store.dispatch('getMenuLessons')
    },
    methods: {
        ...mapMutations([
            'setMenuLessons'
        ]),

        /* getMenuLessons: function () {
            console.log(this.$store.state)
            /* axios.get(`${window.location.origin}/api/menu/data/${state.enlist_id}`)
                .then(function (response) {
                    // handle success
                    console.log(response);
                }) 
        } */

    },
    computed: {
        ...mapState([
            'menuLessons',
            'enlist_id',
        ])
    }
}
</script>