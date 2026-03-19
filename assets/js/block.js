(function (blocks, element, serverSideRender) {
    var el = element.createElement;

    blocks.registerBlockType('wpp/formulaire', {
        title: 'WP Formulaire',
        icon: 'feedback',
        category: 'widgets',

        edit: function () {
            return el(
                'div',
                { className: 'wpp-block-preview' },
                el(serverSideRender, {
                    block: 'wpp/formulaire'
                })
            );
        },

        save: function () {
            return null;
        }
    });
})(
    window.wp.blocks,
    window.wp.element,
    window.wp.serverSideRender
);