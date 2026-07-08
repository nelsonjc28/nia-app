(function (window, $) {
    'use strict';

    window.AdminGroup = {
        folderId: null,
        currentPage: 1,
        spaEnabled: false,
        baseUrl: window.location.origin,
        isLoading: false,

        init: function (options) {
            this.folderId = options.folderId !== undefined && options.folderId !== null
                ? String(options.folderId)
                : null;
            this.spaEnabled = !!options.spaEnabled;
            this.currentPage = 1;
            this.bindEvents();
            this.getContent(1);
        },

        bindEvents: function () {
            var self = this;

            $(document).on('click', '.group-folder-link', function (e) {
                if (!self.spaEnabled) {
                    return;
                }
                e.preventDefault();
                var id = $(this).data('folder-id');
                var name = $(this).data('folder-name') || '';
                self.openFolder(id, name);
            });

            $(document).on('click', '.group-breadcrumb-link', function (e) {
                if (!self.spaEnabled) {
                    return;
                }
                e.preventDefault();
                self.openFolder($(this).data('folder-id'), $(this).text());
            });

            $(document).on('click', '.group-images-pagination .page-link', function (e) {
                e.preventDefault();
                var page = parseInt($(this).data('page'), 10);
                if (!page || page === self.currentPage || self.isLoading) {
                    return;
                }
                self.getContent(page);
            });

            window.addEventListener('popstate', function () {
                if (!self.spaEnabled) {
                    return;
                }
                self.syncFromLocation();
            });
        },

        syncFromLocation: function () {
            var match = window.location.pathname.match(/\/group\/content\/(\d+)/);
            if (!match) {
                return;
            }
            this.folderId = match[1];
            this.setCurrentGroupId(this.folderId);
            this.loadBreadcrumb(this.folderId);
            this.getContent(1);
        },

        setCurrentGroupId: function (id) {
            $('#parent_group_id').val(id);
            $('#groupp_id').val(id);
            $('input[name="parent_group_id"]').val(id);
        },

        showLoading: function () {
            $('#groupContentLoading').addClass('is-visible');
        },

        hideLoading: function () {
            $('#groupContentLoading').removeClass('is-visible');
        },

        dataUrl: function (page) {
            var segment = this.folderId === null ? 'null' : this.folderId;
            return this.baseUrl + '/group/data/' + segment + '?page=' + page;
        },

        getContent: function (page) {
            var self = this;

            if (self.isLoading) {
                return;
            }

            self.currentPage = page || 1;
            self.isLoading = true;
            self.showLoading();

            $.get({
                url: self.dataUrl(self.currentPage),
                success: function (data) {
                    self.renderContent(data);
                },
                error: function (xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function (i, item) {
                            toastr.error(item[0], 'Error!');
                        });
                    } else {
                        toastr.error('No se pudo cargar el contenido.', 'Error!');
                    }
                },
                complete: function () {
                    self.hideLoading();
                    self.isLoading = false;
                }
            });
        },

        renderContent: function (data) {
            var html = '';

            (data.folders || []).forEach(function (folder) {
                html += AdminGroup.folderHtml(folder);
            });

            (data.images || []).forEach(function (image) {
                html += AdminGroup.imageHtml(image);
            });

            $('#content').html(html);
            this.renderPagination(data.pagination || null);
        },

        renderPagination: function (pagination) {
            var $pagination = $('#pagination');
            $pagination.empty();

            if (!pagination || pagination.last_page <= 1) {
                return;
            }

            var html = '<nav class="group-images-pagination py-3" aria-label="Paginación de imágenes">' +
                '<ul class="pagination pagination-primary-soft justify-content-center mb-0">';

            for (var page = 1; page <= pagination.last_page; page++) {
                var active = page === pagination.current_page ? ' active' : '';
                html += '<li class="page-item' + active + '">' +
                    '<a class="page-link" href="#" data-page="' + page + '">' + page + '</a>' +
                '</li>';
            }

            html += '</ul></nav>';
            $pagination.html(html);
        },

        folderHtml: function (folder) {
            var href = this.spaEnabled
                ? '#'
                : this.baseUrl + '/group/content/' + folder.id;
            var linkClass = this.spaEnabled ? 'group-folder-link' : '';
            var dataAttrs = this.spaEnabled
                ? ' data-folder-id="' + folder.id + '" data-folder-name="' + this.escapeAttr(folder.name) + '"'
                : '';

            return (
                '<div class="col-6 col-md-3 mb-3 group-item-folder" id="folder-' + folder.id + '">' +
                    '<div class="row d-flex justify-content-end">' +
                        '<div class="col-2"><i class="fa fa-plus" aria-hidden="true" onclick="showOptions(' + folder.id + ')"></i></div>' +
                    '</div>' +
                    '<div class="row">' +
                        '<div class="group-btn-' + folder.id + '" style="display:none">' +
                            '<button class="btn btn-success-soft btn-round me-1 mb-1 mb-md-0" data-bs-toggle="tooltip" data-bs-placement="top" title="Editar" onclick="editGroup(' + folder.id + ')">' +
                                '<i class="bi bi-pencil-square"></i>' +
                            '</button>' +
                            '<button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete" onclick="deleteGroup(' + folder.id + ')">' +
                                '<i class="bi bi-trash"></i>' +
                            '</button>' +
                        '</div>' +
                        '<div class="col-12 d-flex justify-content-center">' +
                            '<a href="' + href + '" class="' + linkClass + '"' + dataAttrs + '>' +
                                '<i class="fa fa-folder fa-5x" aria-hidden="true"></i>' +
                            '</a>' +
                        '</div>' +
                        '<div class="col-12 d-flex justify-content-center text-center">' +
                            '<a href="' + href + '" class="' + linkClass + '"' + dataAttrs + '><h5 class="mb-0">' + this.escapeHtml(folder.name) + '</h5></a>' +
                        '</div>' +
                    '</div>' +
                '</div>'
            );
        },

        imageHtml: function (image) {
            var src = image.thumbnail_url || image.url || '';

            return (
                '<div class="col-6 col-md-3 mb-3 group-item-image" id="image-' + image.id + '">' +
                    '<div class="card h-100">' +
                        '<div class="row d-flex justify-content-end">' +
                            '<div class="col-2"><i class="fa fa-plus" aria-hidden="true" onclick="showOptions(' + image.id + ')"></i></div>' +
                        '</div>' +
                        '<div class="group-btn-' + image.id + '" style="display:none">' +
                            '<button class="btn btn-danger-soft btn-round mb-0" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete" onclick="deleteGroupImage(' + image.id + ')">' +
                                '<i class="bi bi-trash"></i>' +
                            '</button>' +
                        '</div>' +
                        '<img class="card-img-top" src="' + this.escapeAttr(src) + '" alt="" decoding="async">' +
                        '<div class="card-body p-2"></div>' +
                    '</div>' +
                '</div>'
            );
        },

        openFolder: function (id, name) {
            this.folderId = String(id);
            this.setCurrentGroupId(id);
            this.currentPage = 1;
            window.history.pushState({ groupId: id }, name, this.baseUrl + '/group/content/' + id);
            this.loadBreadcrumb(id);
            this.getContent(1);
        },

        loadBreadcrumb: function (groupId) {
            var $breadcrumb = $('#groupBreadcrumb');
            if (!$breadcrumb.length) {
                return;
            }

            $.get({
                url: this.baseUrl + '/group/breadcrumb/' + groupId,
                success: function (data) {
                    var html = '<li class="breadcrumb-item"><a href="' + AdminGroup.baseUrl + '/group">Grupos</a></li>';
                    (data.trail || []).forEach(function (item, index, arr) {
                        if (index === arr.length - 1) {
                            html += '<li class="breadcrumb-item active" aria-current="page">' + AdminGroup.escapeHtml(item.name) + '</li>';
                            return;
                        }
                        html += '<li class="breadcrumb-item">' +
                            '<a href="' + AdminGroup.baseUrl + '/group/content/' + item.id + '" class="group-breadcrumb-link" data-folder-id="' + item.id + '">' +
                                AdminGroup.escapeHtml(item.name) +
                            '</a>' +
                        '</li>';
                    });
                    $breadcrumb.html(html);
                }
            });
        },

        escapeHtml: function (value) {
            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        },

        escapeAttr: function (value) {
            return this.escapeHtml(value).replace(/'/g, '&#39;');
        }
    };
})(window, jQuery);
