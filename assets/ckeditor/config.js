/**
 * @license Copyright (c) 2003-2023, CKSource Holding sp. z o.o.
 */

CKEDITOR.editorConfig = function(config) {

    // Pengaturan toolbar
    config.toolbarGroups = [
        { name: 'document', groups: ['mode', 'document', 'doctools'] },
        { name: 'clipboard', groups: ['clipboard', 'undo'] },
        { name: 'editing', groups: ['find', 'selection'] },
        { name: 'links' },
        { name: 'insert' },
        { name: 'tools' },
        { name: 'others' },
        '/',
        { name: 'basicstyles', groups: ['basicstyles', 'cleanup'] },
        { name: 'paragraph', groups: ['list', 'indent', 'blocks', 'align'] },
        { name: 'styles' },
        { name: 'colors' }
    ];

    // Tombol toolbar
    config.removeButtons = '';

    // Format tulisan
    config.format_tags = 'p;h1;h2;h3;h4;pre';

    // Tinggi editor
    config.height = 250;

    // Integrasi CKFinder baru
    config.filebrowserBrowseUrl = 'assets/ckfinder/ckfinder.html';
    config.filebrowserImageBrowseUrl = 'assets/ckfinder/ckfinder.html?type=Images';

    config.filebrowserUploadUrl =
        'assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files';

    config.filebrowserImageUploadUrl =
        'assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images';

};