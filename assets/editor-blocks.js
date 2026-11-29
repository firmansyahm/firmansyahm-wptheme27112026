(function (wp, definitions) {
  const { createElement: el, Fragment } = wp.element;
  const { InspectorControls, useBlockProps } = wp.blockEditor;
  const { PanelBody, SelectControl, TextControl } = wp.components;
  const { __ } = wp.i18n;
  const ServerSideRender = wp.serverSideRender.ServerSideRender || wp.serverSideRender.default || wp.serverSideRender;

  Object.entries(definitions).forEach(([name, definition]) => {
    wp.blocks.registerBlockType(name, {
      apiVersion: 3,
      title: definition.title,
      icon: definition.icon,
      category: 'widgets',
      attributes: definition.attributes,
      supports: { html: false, className: false, customClassName: false },
      edit({ attributes, setAttributes }) {
        const blockProps = useBlockProps();
        const controls = Object.entries(definition.fields).map(([key, label]) => {
          const props = {
            key,
            label,
            value: attributes[key],
            onChange: (value) => setAttributes({ [key]: value }),
          };
          return key === 'layout'
            ? el(SelectControl, {
                ...props,
                options: [
                  { value: 'home', label: __('Homepage grid', 'haohaomandarin') },
                  { value: 'listing', label: __('Full services list', 'haohaomandarin') },
                ],
              })
            : el(TextControl, props);
        });
        if (name === 'haohaomandarin/services') {
          controls.push(el('p', { key: 'services-help' }, __('Edit individual cards in Services → All Services.', 'haohaomandarin')));
        }
        return el(Fragment, null,
          el(InspectorControls, null,
            el(PanelBody, { title: definition.title, initialOpen: true }, controls)
          ),
          el('div', blockProps,
            el('div', { inert: '', className: 'hh-editor-preview', 'aria-hidden': true },
              el(ServerSideRender, { block: name, attributes })
            )
          )
        );
      },
      save: () => null,
    });
  });
})(window.wp, window.haohaomandarinBlocks);
