(function (window, $) {
    'use strict';

    window.ImageFront = {
        folderId: null,
        currentPage: 1,
        spaEnabled: true,
        baseUrl: window.location.origin,
        downloadRouteTemplate: '',
        galleryInstance: null,
        galleryHost: null,
        isLoading: false,
        activeRequestId: 0,

        init: function (options) {
            this.folderId = options.folderId !== undefined && options.folderId !== null
                ? String(options.folderId)
                : null;
            this.downloadRouteTemplate = options.downloadRouteTemplate || '';
            this.currentPage = 1;
            this.activeRequestId += 1;
            this.bindEvents();
            this.loadContent(1);
        },

        bindEvents: function () {
            var self = this;

            $(document).on('click', '.photo-front-folder-link', function (e) {
                e.preventDefault();
                var id = $(this).data('folder-id');
                var name = $(this).data('folder-name') || '';
                self.openFolder(id, name);
            });

            $(document).on('click', '.photo-front-breadcrumb-link', function (e) {
                e.preventDefault();
                self.openFolder($(this).data('folder-id'), $(this).text());
            });

            $(document).on('click', '.photo-front-images-pagination .page-link', function (e) {
                e.preventDefault();
                var page = parseInt($(this).data('page'), 10);
                if (!page || page === self.currentPage || self.isLoading) {
                    return;
                }
                self.loadContent(page);
            });

            $(document).on('click', '.photo-front-download', function (e) {
                e.stopPropagation();
            });

            $(document).on('click', '#photoFrontGalleryGrid .photo-front-card-img-wrap', function (e) {
                e.preventDefault();
                self.openDynamicGallery($(this).closest('.photo-front-gallery-item'));
            });

            window.addEventListener('popstate', function () {
                self.syncFromLocation();
            });
        },

        syncFromLocation: function () {
            var match = window.location.pathname.match(/\/image\/front(?:\/(\d+))?$/);
            if (!match) {
                return;
            }
            this.folderId = match[1] ? String(match[1]) : null;
            this.currentPage = 1;
            this.activeRequestId += 1;
            this.clearGalleryDom();
            this.loadBreadcrumb(this.folderId);
            this.loadContent(1);
        },

        showLoading: function () {
            $('#photoFrontLoading').addClass('is-visible');
        },

        hideLoading: function () {
            $('#photoFrontLoading').removeClass('is-visible');
        },

        dataUrl: function (page) {
            var segment = this.folderId === null ? '' : '/' + this.folderId;
            return this.baseUrl + '/image/front/data' + segment + '?page=' + page;
        },

        clearGalleryDom: function () {
            var grid = document.getElementById('photoFrontGalleryGrid');
            if (grid) {
                grid.textContent = '';
            }
        },

        loadContent: function (page) {
            var self = this;
            var requestId = this.activeRequestId;
            var folderIdAtRequest = this.folderId;

            if (self.isLoading) {
                return;
            }

            self.currentPage = page || 1;
            self.destroyLightGallery();
            self.isLoading = true;
            self.showLoading();

            $.get({
                url: self.dataUrl(self.currentPage),
                success: function (data) {
                    if (requestId !== self.activeRequestId || folderIdAtRequest !== self.folderId) {
                        return;
                    }

                    self.renderFolders(data.folders || []);
                    self.renderImages(data.images || []);
                    self.renderPagination(data.pagination || null);
                },
                error: function (xhr) {
                    if (requestId !== self.activeRequestId) {
                        return;
                    }
                    if (xhr.status === 403 && xhr.responseJSON && xhr.responseJSON.locked) {
                        window.location.href = self.folderUrl(self.folderId);
                        return;
                    }
                    toastr.error('No se pudo cargar la galería.', 'Error!');
                },
                complete: function () {
                    if (requestId !== self.activeRequestId) {
                        return;
                    }
                    self.hideLoading();
                    self.isLoading = false;
                }
            });
        },

        renderFolders: function (folders) {
            var html = '';
            folders.forEach(function (folder) {
                html += ImageFront.folderHtml(folder);
            });
            $('#photoFrontFolders').html(html);
        },

        renderImages: function (images) {
            var grid = document.getElementById('photoFrontGalleryGrid');
            if (!grid) {
                return;
            }

            grid.textContent = '';

            if (!images.length) {
                return;
            }

            var fragment = document.createDocumentFragment();
            images.forEach(function (image) {
                var node = ImageFront.createImageNode(image);
                if (node) {
                    fragment.appendChild(node);
                }
            });

            grid.appendChild(fragment);
        },

        createImageNode: function (image) {
            var thumb = image.thumbnail_url || image.full_url || '';
            var full = image.full_url || thumb;
            var downloadUrl = this.downloadRouteTemplate.replace('__IMAGE_ID__', image.image_id);

            var col = document.createElement('div');
            col.className = 'col photo-front-gallery-item';
            col.setAttribute('data-group-image-id', String(image.id));
            col.setAttribute('data-full-url', full);

            var card = document.createElement('div');
            card.className = 'card h-100 watermarked mb-0 d-flex flex-column';

            var imgWrap = document.createElement('div');
            imgWrap.className = 'photo-front-card-img-wrap flex-shrink-0 photo-front-card-img-clickable';

            var img = document.createElement('img');
            img.className = 'card-img-top';
            img.alt = '';
            img.decoding = 'async';
            img.src = thumb;

            var watermark = document.createElement('img');
            watermark.className = 'photo-front-card-watermark';
            watermark.alt = '';
            watermark.src = window.photoFrontWatermarkUrl || '';

            imgWrap.appendChild(img);
            imgWrap.appendChild(watermark);

            var body = document.createElement('div');
            body.className = 'card-body py-2 px-2 mt-auto border-top border-light';

            var actions = document.createElement('div');
            actions.className = 'd-flex flex-wrap gap-2 justify-content-center';

            if (!image.is_sold) {
                var cartBtn = document.createElement('button');
                cartBtn.type = 'button';
                cartBtn.className = 'btn btn-primary btn-sm px-3';
                cartBtn.innerHTML = '<i class="fa fa-shopping-cart" aria-hidden="true"></i>';
                cartBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (typeof window.addItem === 'function') {
                        window.addItem(image.id);
                    }
                });
                actions.appendChild(cartBtn);
            }

            if (image.can_download) {
                var dl = document.createElement('a');
                dl.href = downloadUrl;
                dl.className = 'btn btn-primary btn-sm px-3 photo-front-download';
                dl.innerHTML = '<i class="fa fa-download" aria-hidden="true"></i>';
                dl.addEventListener('click', function (e) {
                    e.stopPropagation();
                });
                actions.appendChild(dl);
            }

            body.appendChild(actions);
            card.appendChild(imgWrap);
            card.appendChild(body);
            col.appendChild(card);

            return col;
        },

        folderHtml: function (folder) {
            return (
                '<div class="col-6 col-sm-4 col-md-3 col-xl-2 photo-front-folder-cell" id="folder-' + folder.id + '">' +
                    '<div class="row">' +
                        '<div class="col-12">' +
                            '<a class="photo-front-folder-link w-100" href="#" data-folder-id="' + folder.id + '" data-folder-name="' + this.escapeAttr(folder.name) + '">' +
                                '<i class="fa fa-folder" aria-hidden="true"></i>' +
                                '<span class="h6 mb-0 mt-1 text-center px-1">' + this.escapeHtml(folder.name) + '</span>' +
                            '</a>' +
                        '</div>' +
                    '</div>' +
                '</div>'
            );
        },

        renderPagination: function (pagination) {
            var $pagination = $('#photoFrontPagination');
            $pagination.empty();

            if (!pagination || pagination.last_page <= 1) {
                return;
            }

            var html = '<nav class="photo-front-images-pagination mt-4" aria-label="Paginación de fotos">' +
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

        openDynamicGallery: function ($item) {
            if (!$item || !$item.length || typeof lightGallery !== 'function') {
                return;
            }

            var $items = $('#photoFrontGalleryGrid .photo-front-gallery-item');
            var dynamicEl = [];
            $items.each(function () {
                dynamicEl.push({
                    src: $(this).attr('data-full-url') || '',
                    thumb: $(this).find('img.card-img-top').attr('src') || ''
                });
            });

            var index = $items.index($item);
            if (index < 0) {
                index = 0;
            }

            this.destroyLightGallery();

            this.galleryHost = document.getElementById('photoFrontLightGalleryHost');
            if (!this.galleryHost) {
                this.galleryHost = document.createElement('div');
                this.galleryHost.id = 'photoFrontLightGalleryHost';
                document.body.appendChild(this.galleryHost);
            }

            var self = this;
            this.galleryInstance = lightGallery(this.galleryHost, {
                dynamic: true,
                dynamicEl: dynamicEl,
                index: index,
                download: false,
                thumbnail: true
            });

            var onClose = function () {
                self.galleryHost.removeEventListener('lgAfterClose', onClose);
                self.destroyLightGallery();
            };

            this.galleryHost.addEventListener('lgAfterClose', onClose);
            this.galleryInstance.openGallery(index);
        },

        folderUrl: function (id) {
            if (id === null || id === undefined || id === '') {
                return this.baseUrl + '/image/front';
            }
            return this.baseUrl + '/image/front/' + id;
        },

        openFolder: function (id, name) {
            this.folderId = id ? String(id) : null;
            this.currentPage = 1;
            this.activeRequestId += 1;
            this.destroyLightGallery();
            this.clearGalleryDom();
            $('#photoFrontPagination').empty();
            window.history.pushState({ folderId: id }, name, this.folderUrl(id));
            this.loadBreadcrumb(id);
            this.loadContent(1);
        },

        loadBreadcrumb: function (groupId) {
            var $breadcrumb = $('#photoFrontBreadcrumb');
            if (!$breadcrumb.length) {
                return;
            }

            if (!groupId) {
                $breadcrumb.html(
                    '<li class="breadcrumb-item"><a href="' + this.baseUrl + '/home">Home</a></li>' +
                    '<li class="breadcrumb-item active" aria-current="page"><a href="' + this.folderUrl(null) + '">Fotos</a></li>'
                );
                return;
            }

            $.get({
                url: this.baseUrl + '/image/front/breadcrumb/' + groupId,
                success: function (data) {
                    var html = '<li class="breadcrumb-item"><a href="' + ImageFront.baseUrl + '/home">Home</a></li>';
                    html += '<li class="breadcrumb-item"><a href="' + ImageFront.folderUrl(null) + '">Fotos</a></li>';
                    (data.trail || []).forEach(function (item, index, arr) {
                        if (index === arr.length - 1) {
                            html += '<li class="breadcrumb-item active" aria-current="page">' + ImageFront.escapeHtml(item.name) + '</li>';
                            return;
                        }
                        html += '<li class="breadcrumb-item">' +
                            '<a href="#" class="photo-front-breadcrumb-link" data-folder-id="' + item.id + '">' +
                                ImageFront.escapeHtml(item.name) +
                            '</a>' +
                        '</li>';
                    });
                    $breadcrumb.html(html);
                }
            });
        },

        destroyLightGallery: function () {
            if (this.galleryInstance) {
                try {
                    this.galleryInstance.destroy(true);
                } catch (e) {
                    /* ignore */
                }
                this.galleryInstance = null;
            }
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
