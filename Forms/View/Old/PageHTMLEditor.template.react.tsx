import React, { useEffect, useRef, useState, useLayoutEffect, useMemo } from '/node_modules/react';
import { useDraggable, useDroppable, DragDropProvider } from '@nm/@dnd-kit/react';
import { HTML } from '@nm/@numbers-framework/frontend-react';
import { Dialog } from '/src/Numbers/Dialog.jsx';
import { InternalizationGlobal, loc } from '/src/Numbers/Internalization.jsx';
import { array_build_tree, array_sort_column, css2json, str_trim, parse_html_to_json, array_key_get, array_key_set, render_json_to_html } from '/src/Numbers/Functions.js';
import {
	MultiRootEditor,
  //DecoupledEditor,
	AutoImage,
	Autosave,
	BlockQuote,
	Bold,
	Code,
	Emoji,
	Essentials,
	GeneralHtmlSupport,
	Heading,
	ImageBlock,
	ImageInsertViaUrl,
	ImageToolbar,
	Indent,
	IndentBlock,
	Italic,
	Link,
	List,
	ListProperties,
	MediaEmbed,
	Mention,
	Paragraph,
	PasteFromOffice,
	Strikethrough,
	Table,
	TableCaption,
	TableCellProperties,
	TableColumnResize,
	TableProperties,
	TableToolbar,
	TodoList,
	Underline,
	WordCount
} from '/node_modules/ckeditor5';
import { useMultiRootEditor } from '/node_modules/@ckeditor/ckeditor5-react';
import '/node_modules/ckeditor5/dist/ckeditor5.css';
import styled from '/node_modules/styled-components';
import { RequestAPIPost } from '/src/Numbers/Request.ts';
import DOMPurify from '/node_modules/dompurify';
// css
import '/src/Numbers/html_editor.css';
// import tailwind 4 via 2 helpers
// import '/src/Numbers/view_tailwind.css';
// import '/src/tailwind.css';

const editorConfig = {
  licenseKey: 'GPL',
  placeholder: loc('NF.Form.AddHTMLContentHere', 'Add HTML content here...'),
  plugins: [
    AutoImage,
    Autosave,
    BlockQuote,
    Bold,
    Code,
    Emoji,
    Essentials,
    GeneralHtmlSupport,
    Heading,
    ImageBlock,
    ImageInsertViaUrl,
    ImageToolbar,
    Indent,
    IndentBlock,
    Italic,
    Link,
    List,
    ListProperties,
    MediaEmbed,
    Mention,
    Paragraph,
    PasteFromOffice,
    Strikethrough,
    Table,
    TableCaption,
    TableCellProperties,
    TableColumnResize,
    TableProperties,
    TableToolbar,
    TodoList,
    Underline,
    WordCount
  ],
  toolbar: [
    'heading',
    '|',
    'bold',
    'italic',
    'underline',
    'strikethrough',
    'code',
    '|',
    'emoji',
    'link',
    'insertImageViaUrl',
    'mediaEmbed',
    'insertTable',
    'blockQuote',
    '|',
    'bulletedList',
    'numberedList',
    'todoList',
    'outdent',
    'indent'
  ]
};

const editorInitialData = { content: '' };

const PanelBordered = styled.div`
  border: 3px double #000;
`;
const PanelItemsCenter = styled.div`
  border-top: 3px double #000;
  text-align: center;
`;
const PanelItemsLeft = styled.div`
  border-top: 3px double #000;
  text-align: left;
`;
const PanelItemsIconHolder = styled.div`
  position: relative;
  /*padding: 0.25em;*/
`;
const PanelItemsTextAndIconList = styled.ul`
  padding-left: 0.25em;
`;
const PanelOneItemIcon = styled.span`
  position: relative;
  /*border: 1px solid #ccc;*/
  height: 26px;
  width: 26px;
  text-align: center;
  vertical-align: middle;
  padding: 0.25em;
`;
const PropertiesBordered = styled.div`
  border: 3px double #000;
  margin-top: 1em;
`;
const PropertiesTable = styled.table`
  border-top: 3px double #000;
`;
const CanvasBordered = styled.div`
  border: 3px double #000;
`;
const CanvasTitleTable = styled.table`
  border-bottom: 3px double #000;
`;
const EditElementDiv = styled.div`
  cursor: pointer;
  cursor: hand;
  position: absolute;
  float: right;
  z-index: 10;
`;

const DragAndDropPanelItems = ({type, item_key, item}) => {
  const { ref, handleRef } = useDraggable({
    id: 'nf_dnd_draggable_' + item_key,
  });
  if (type == 'icons') {
    return (
      <>
        <span ref={ref}>
          <button className="nf_drag_and_hover_icon_button" ref={handleRef}>
            <HTML.Icon tag="i" type={item.icon} title={loc(item.loc, item.name)} style={{height: '24px', width: '24px'}} />
          </button>
        </span>
      </>
    );
  } else {
    return (
      <>
        <span ref={ref}>
          <button className="nf_drag_and_hover_list_button" ref={handleRef}>
            <HTML.Icon tag="i" type={item.icon} />{' '}{loc(item.loc, item.name)}
          </button>
        </span>
      </>
    );
  }
};

const DragAndDropCanvasItems = ({dom_id, dom_tag, dom_attributes, dom_children, deleteOnClick, editOnClick}) => {
  if (dom_children && !Array.isArray(dom_children)) {
    dom_children = [dom_children];
  }
  if (!dom_attributes['data-no_children']) {
    // main node
    const {isDropTarget:isOver, ref:setNodeRef} = useDroppable({
      id: dom_id,
      data: {
        dom_id: dom_id,
      }
    });
    if (isOver && dom_attributes['className'].indexOf('nf_glowing_container_drag_target') == -1) {
      dom_attributes['className']+= ' ' + 'nf_glowing_container_drag_target';
    } else if (!isOver) {
      dom_attributes['className'] = dom_attributes['className'].replace('nf_glowing_container_drag_target', '');
    }
    // up node
    const {isDropTarget:isOverUp, ref:setNodeRefUp} = useDroppable({
      id: dom_id + '__up',
      data: {
        dom_id: dom_id,
        type: 'up'
      }
    });
    let dom_attributes_up = {
      'className': dom_attributes['className'] + ' nf_glowing_container_up_and_down',
    }
    if (isOverUp && dom_attributes_up['className'].indexOf('nf_glowing_container_drag_target') == -1) {
      dom_attributes_up['className']+= ' ' + 'nf_glowing_container_drag_target';
    } else if (!isOverUp) {
      dom_attributes_up['className'] = dom_attributes_up['className'].replace('nf_glowing_container_drag_target', '');
    }
    // down node
    const {isDropTarget:isOverDown, ref:setNodeRefDown} = useDroppable({
      id: dom_id + '__down',
      data: {
        dom_id: dom_id,
        type: 'down'
      }
    });
    let dom_attributes_down = {
      'className': dom_attributes['className'] + ' nf_glowing_container_up_and_down',
    }
    if (isOverDown && dom_attributes_down['className'].indexOf('nf_glowing_container_drag_target') == -1) {
      dom_attributes_down['className']+= ' ' + 'nf_glowing_container_drag_target';
    } else if (!isOverDown) {
      dom_attributes_down['className'] = dom_attributes_down['className'].replace('nf_glowing_container_drag_target', '');
    }
    // links to the right
    dom_children.push(
      <>
        <EditElementDiv id={dom_id + '_controls'} className="nf_glowing_container_controls">
          <button onClick={() => deleteOnClick(dom_id)}>
            <HTML.Icon tag="i" type="material-symbols-outlined light delete" />
          </button>
          <button onClick={() => editOnClick(dom_id)}>
            <HTML.Icon tag="i" type="material-symbols-outlined light edit_note" />
          </button>
        </EditElementDiv>
      </>
    );
    let dom_children2 = [
      React.createElement(
        'div',
        {...dom_attributes_up, ref: setNodeRefUp, key: dom_id + '__up', 'data-dom_id': dom_id + '__up'},
        [<span>&nbsp;</span>],
      ),
      React.createElement(
        dom_tag,
        {...dom_attributes, ref: setNodeRef, key: dom_id, 'data-dom_id': dom_id},
        dom_children,
      ),
      React.createElement(
        'div',
        {...dom_attributes_down, ref: setNodeRefDown, key: dom_id + '__down', 'data-dom_id': dom_id + '__down'},
        [<span>&nbsp;</span>],
      ),
    ];
    return React.createElement(
      'div',
      {key: dom_id + '_parent'},
      dom_children2,
    );
  } else {
    // we need to inject position
    if (!dom_attributes?.style) {
      dom_attributes.style = {};
      if (typeof dom_attributes.style['position'] == 'undefined') {
        dom_attributes.style['position'] = 'relative';
      }
    }
    return React.createElement(
      dom_tag,
      {...dom_attributes, key: dom_id},
      dom_children,
    );
  }
};

const showAdditionalDomInfo = (dom_id) => {
  return (
    <>
      <div className="nf_div_up_and_down_arrow">
        {HTML.Icon({tag: 'i', type: 'material-symbols-outlined regular play_arrow'})}
        {loc('NF.Form.DomID', 'Dom #') + ': ' + dom_id}
      </div>
    </>
  );
};

const RenderHtmlOnce = ({ html, className, key }) => {
  const ref = useRef(null);
  useEffect(() => {
    DOMPurify.addHook('uponSanitizeAttribute', function (currentNode, hookEvent) {
      // Only allow 'onclick' on button tags
      if (hookEvent.attrName === 'onclick' && currentNode.tagName === 'A') {
        hookEvent.forceKeepAttr = true; // Tell DOMPurify to preserve this attribute
      }
    });
    ref.current.innerHTML = DOMPurify.sanitize(html, {
      FORBID_TAGS: ['script'], // 'style', 'script', 'iframe', 'object', 'embed', 'form'
      FORBID_ATTR: ['onerror', 'onload', 'onmouseover', 'onfocus', 'onblur'], // 'style', 'onclick'
      ALLOWED_URI_REGEXP: /^(?:https?|ftp|mailto):/i,
    });
  }, []);
  return <div ref={ref} className={className} key={key} />;
};

const PageHTMLEditor = ({
  colBreakpoints = { xs: 12, md: 12, lg: 12, xxl: 12 },
  props,
  loaded,
}: any) => {
  const {
    sm_frontend_tag_with_attributes: Tags,
    sm_frontend_tag_global_attributes: TagGlobalAttributes,
    page_data: PageData,
    test_data: TestData,
    texts_options: TextsOptions,
    files_options: FilesOptions,
    links_options: LinksOptions,
    shareable_options: ShareableOptions,
  } = props;

  const {
    Internalization,
    Users,
  } = loaded;

  const colBreakpointPanel  = { xs: 2, md: 2, lg: 2, xxl: 2 };
  const colBreakpointCanvas  = { xs: 10, md: 10, lg: 10, xxl: 10 };
  const colBreakpointOneItem  = { xs: 4, md: 4, lg: 4, xxl: 4 };
  const colBreakpointSwitchPanel  = { xs: 12, md: 12, lg: 12, xxl: 12 };

  InternalizationGlobal.Groups = Internalization.Groups;
  InternalizationGlobal.Settings = Internalization.Settings;
  const User = Users.Settings;

  const [canvasHolderHeight, setCanvasHolderHeight] = useState(250);
  const [canvasHolderWidth, setCanvasHolderWidth] = useState(750);
  const panelHolderRef = useRef(null);
  const [panelType, setPanelType] = useState('icons');
  const canvasHolderRef = useRef(null);
  const propertiesHolderRef = useRef(null);

  const [domHTML, setDomHTML] = useState(PageData['t9_page_html_content_wysiwyg']);
  const [domCSS, setDomCSS] = useState(PageData['t9_page_css_styles']);
  const [domParsed, setDomParsed] = useState([]);
  const [parametersItems, setParametersItems] = useState([]);

  const [domItems, setDomItems] = useState(null);
  const [domOneItem, setDomOneItem] = useState(null);
  const [domOneParent, setDomOneParent] = useState(null);
  const canvasHTMLRef = useRef(null);
  const [canvasBorderAllElements, setCanvasBorderAllElements] = useState(false);
  const [canvasBorderAllAlways, setCanvasBorderAllAlways] = useState(false);
  const [modalElementType, setModalElementType] = useState('paragraph');
  const [modalElementDropId, setModalElementDropId] = useState(null);
  const [modalElementDropData, setModalElementDropData] = useState(null);
  const [modalElementParameters, setModalElementParameters] = useState(null);
  const [canvasDimensionWidth, setCanvasDimensionWidth] = useState(1440);
  const [canvasDimensionHeight, setCanvasDimensionHeight] = useState(900);
  const [isModalDialogOpen, setIsModalDialogOpen] = useState(false);
  const [isEditDialogOpen, setIsEditDialogOpen] = useState(false);
  const [isStyleDialogOpen, setIsStyleDialogOpen] = useState(false);
  const [isParametersDialogOpen, setIsParametersDialogOpen] = useState(false);
  const [modalEditDomId, setModalEditDomId] = useState(null);
  const [modalEditParameters, setModalEditParameters] = useState(null);
  const [modalStyleParameters, setModalStyleParameters] = useState(null);
  const [toolbarElementOpen, setToolbarElementOpen] = useState(false);

  const nf_t9_texts_code_ref = useRef(null);
  const nf_t9_list_item_num_ref = useRef(null);
  const nf_t9_table_rows_ref = useRef(null);
  const nf_t9_table_cols_ref = useRef(null);
  const nf_t9_element_attributes_ref = useRef(null);
  const nf_t9_element_styles_ref = useRef(null);
  const nf_t9_header_type_ref = useRef(null);
  const nf_t9_file_code_ref = useRef(null);
  const nf_t9_links_code_ref = useRef(null);
  const nf_t9_pagparam_name_new_ref = useRef(null);
  const nf_t9_pagparam_sm_sharefield_code_ref = useRef(null);
  const nf_t9_variable_ref = useRef(null);

  const ListItemsOptions = {
    1: {name: 1},
    2: {name: 2},
    3: {name: 3},
    4: {name: 4},
    5: {name: 5},
    6: {name: 6},
    7: {name: 7},
    8: {name: 8},
    9: {name: 9},
    10: {name: 10},
    11: {name: 11},
    12: {name: 12},
    13: {name: 13},
    14: {name: 14},
    15: {name: 15},
    16: {name: 16},
    17: {name: 17},
    18: {name: 18},
    19: {name: 19},
    20: {name: 20},
    21: {name: 21},
    22: {name: 22},
    23: {name: 23},
    24: {name: 24},
    25: {name: 25},
    26: {name: 26},
    27: {name: 27},
    28: {name: 28},
    29: {name: 29},
    30: {name: 30},
  };

  const HeadersOptions = {
    'h1': {name: 'H1', value: 'h1'},
    'h2': {name: 'H2', value: 'h2'},
    'h3': {name: 'H3', value: 'h3'},
    'h4': {name: 'H4', value: 'h4'},
    'h5': {name: 'H5', value: 'h5'},
    'h6': {name: 'H6', value: 'h6'},
  };

  const editorProps = useMemo(() => ({
    editor: MultiRootEditor,
    isLayoutReady: isModalDialogOpen,
    data: editorInitialData,
    config: editorConfig,
  }), [isModalDialogOpen]);

  const {
    editor,
    toolbarElement,
    editableElements,
    data: editorData,
    setData: setEditorData,
    attributes,
    setAttributes
  } = useMultiRootEditor(editorProps);

  const panelItems = {
    div: {name: 'Div', item_key: 'div', loc: 'NF.Form.Div', icon: 'material-symbols-outlined regular square', drag: true, tag: 'div', has_plain_text: true},
    header: {name: 'Header', item_key: 'header', loc: 'NF.Form.Header', icon: 'material-symbols-outlined regular text_fields', drag: true, tag: 'h*', has_plain_text: true},
    paragraph: {name: 'Paragraph', item_key: 'paragraph', loc: 'NF.Form.Paragraph', icon: 'material-symbols-outlined regular short_text', drag: true, tag: 'p', has_plain_text: true},
    list_bulleted: {name: 'Bulleted List', item_key: 'list_bulleted', loc: 'NF.Form.BulletedList', icon: 'material-symbols-outlined regular format_list_bulleted', drag: true, tag: 'ul'},
    list_numbered: {name: 'Numbered List', item_key: 'list_numbered', loc: 'NF.Form.NumberedList', icon: 'material-symbols-outlined regular format_list_numbered', drag: true, tag: 'ol'},
    table_view: {name: 'Table', item_key: 'table_view', loc: 'NF.Form.Table', icon: 'material-symbols-outlined regular table_view', drag: true, tag: 'table'},
    img: {name: 'Image', item_key: 'img', loc: 'NF.Form.Image', icon: 'material-symbols-outlined regular image', drag: true, tag: 'img', has_plain_text: false},
    a: {name: 'Link', item_key: 'a', loc: 'NF.Form.Link', icon: 'material-symbols-outlined regular link', drag: true, tag: 'a', has_plain_text: true},
    hr: {name: 'Horizontal Rule', item_key: 'hr', loc: 'NF.Form.HorizontalRule', icon: 'material-symbols-outlined regular view_stream', drag: true, tag: 'hr', has_plain_text: false},
    // variable last, add before
    var: {name: 'Variable', item_key: 'var', loc: 'NF.Form.Variable', icon: 'material-symbols-outlined regular superscript', drag: true, tag: 'pre', has_plain_text: false},
  };

  useLayoutEffect(() => {
    if (canvasHolderRef.current) {
      const { top, height } = canvasHolderRef.current.getBoundingClientRect();
      const { innerWidth: screenWidth, innerHeight: screenHeight } = window;
      const newHeight = screenHeight - top - 25;
      setCanvasHolderHeight(newHeight);
      setCanvasHolderWidth(screenWidth - 200 - 15);
    }
  }, []);

  useEffect(() => {
    // parameters
    let parameters = Object.values(PageData['\\Numbers\\Templates\\Forms\\Model\\Page\\Parameters'] ?? []);
    if (parameters === null) {
      parameters = [];
    }
    setParametersItems(parameters);
    // dom parsed
    setDomParsed(parse_html_to_json(domHTML));
  }, []);

  const deleteDomItems = (dom_id: any) => {
    const dom_index = dom_id.split('__')[1].split('_');
    const domCopyParsed = [...domParsed];
    array_key_set(domCopyParsed, [...dom_index], null);
    setDomParsed(domCopyParsed);
  };

  const editDomItems = (dom_id: any) => {
    const dom_index = dom_id.split('__')[1].split('_');
    const item = array_key_get(domParsed, [...dom_index]);
    setModalEditDomId(dom_id);
    let attributes = Object.assign({}, item.props ?? {});
    let style = attributes?.style ?? '';
    delete attributes['style'];
    let split_attributes = Object.keys(attributes).map(function(key) {
      return key + '="' + attributes[key] + '"';
    }).join("\n");
    // reset form
    setModalEditParameters({
      nf_t9_element_attributes: split_attributes,
      nf_t9_element_styles: style,
    });
    nf_t9_element_attributes_ref.current.value = split_attributes;
    nf_t9_element_styles_ref.current.value = style;
    // open dialog
    setIsEditDialogOpen(true);
  };

  const renderDomItemsToCanvas = () => {
    if (!domParsed) {
      return;
    }
    const data_id_index = 'nf_node__';
    return [...domParsed].map((item: any, index: any, array: any) => {
      let children = [loc('NF.Form.PlaceContentHere', 'Place content here...')];
      const data_id_index_new = data_id_index + index;
      if (typeof item == 'object' && !!item.children && item.children.length > 0) {
        children = renderDomItemsToCanvasChildren(item.children, data_id_index_new);
      }
      const attributes = processAttributes(
        item.props,
        item.type,
        item,
        data_id_index_new,
      ) ?? {};
      return (
        <>
          <DragAndDropCanvasItems
            dom_id={data_id_index_new}
            dom_tag={item.type}
            dom_attributes={attributes}
            dom_children={children}
            deleteOnClick={deleteDomItems}
            editOnClick={editDomItems}
          />
        </>
      );
    });
  };

  const replaceParameters = (content, parameters, test_data) => {
    return content; //  + ' ' + JSON.stringify(parameters)
  };

  const renderDomItemsToCanvasChildren = (items: any, data_id_index: any) => {
    const upperChildrenLength = items.length;
    return [...items].map((item, index, array) => {
      let children = [loc('NF.Form.PlaceContentHere', 'Place content here...')];
      const data_id_index_new = data_id_index + '_children_' + index;
      let hasChildren = false;
      if (item === null) {
        return '';
      }
      if (typeof item !== 'object') {
        return item;
      }
      let attributes = processAttributes(
        item.props,
        item.type,
        item,
        data_id_index_new,
      );
      if (!!item.children && item.children.length > 0) {
        children = renderDomItemsToCanvasChildren(item.children, data_id_index_new);
        hasChildren = true;
      }
      /*
      let flagExistingHTMLContent = false;
      if (item.t9_pagdom_dom_tag_attributes['data-t9_links_code']) {
        const links_item = LinksOptions[item.t9_pagdom_dom_tag_attributes['data-t9_links_code']];
        attributes['className']+= ' ' + (item.t9_pagdom_dom_tag_attributes['class'] ?? 'nf_a');
        attributes['href'] = links_item.url;
        children = [HTML.Tag({tag: 'span', have_html: true, value: item.t9_pagdom_dom_tag_attributes['data-html']})];
      } else if (item.t9_pagdom_dom_tag_attributes['data-t9_texts_code']) {
        const texts_item = TextsOptions[item.t9_pagdom_dom_tag_attributes['data-t9_texts_code']];
        const temp_replaced = replaceParameters(texts_item['content_wysiwyg'], JSON.parse(texts_item['content_parameters']), TestData);
        if (texts_item['type'] == 'TEXT') {
          children = temp_replaced as any;
        } else if (texts_item['type'] == 'HTML') {
          children = HTML.Tag({tag: 'div', have_html: true, value: temp_replaced});
        }
        flagExistingHTMLContent = hasChildren = true;
      } else if (item.t9_pagdom_dom_tag_attributes['data-html']) {
        children = HTML.Tag({tag: 'div', have_html: true, value: item.t9_pagdom_dom_tag_attributes['data-html']});
        flagExistingHTMLContent = hasChildren = true;
      } else if (item.t9_pagdom_dom_tag_attributes['data-t9_file_code']) {
        const files_item = FilesOptions[item.t9_pagdom_dom_tag_attributes['data-t9_file_code']];
        children = [
          HTML.Img({
            className: 'nf_img',
            src: files_item.url ?? files_item.file_url,
            alt: files_item.name
          }),
        ];
      } else if (item.t9_pagdom_dom_tag_name == 'hr') {
        item.t9_pagdom_dom_tag_name = 'div';
        children = [
          HTML.Tag({tag: 'hr'}),
        ];
        flagExistingHTMLContent = hasChildren = true;
      } else if (item.t9_pagdom_dom_tag_attributes['data-variable']) {
        children = HTML.Tag({tag: 'div', have_html: true, value: item.t9_pagdom_dom_tag_attributes['data-variable']});
        flagExistingHTMLContent = hasChildren = true;
      }
      // up and down
      const previousValue = array[index - 1] ?? null;
      const nextValue = array[index + 1] ?? null;
      const orderParts = item.t9_pagdom_dom_order.split('_');
      const lastPart = parseInt(orderParts[orderParts.length - 1]);
      let orderUp = '';
      let domUp = '';
      let orderDown = '';
      let domDown = '';
      let orderCurrent = item.t9_pagdom_dom_order + '_1000';
      if (previousValue == null) {
        orderParts[orderParts.length - 1] = parseInt(lastPart/2).toString().padStart(4, '0');
        domUp = orderUp = orderParts.join('_');
      } else {
        // need to calculate
        let previousDomOrderParts = previousValue.t9_pagdom_dom_order.split('_');
        let previousLastPart = parseInt(previousDomOrderParts[previousDomOrderParts.length - 1]);
        previousDomOrderParts[previousDomOrderParts.length - 1] = parseInt(previousLastPart + (lastPart - previousLastPart)/2).toString().padStart(4, '0');
        domUp = orderUp = previousDomOrderParts.join('_');
      }
      if (nextValue == null) {
        orderParts[orderParts.length - 1] = lastPart + 1000;
        domDown = orderDown = orderParts.join('_');
      } else {
        // need to calculate
        let nextDomOrderParts = nextValue.t9_pagdom_dom_order.split('_');
        let nextLastPart = parseInt(nextDomOrderParts[nextDomOrderParts.length - 1]);
        nextDomOrderParts[nextDomOrderParts.length - 1] = parseInt((nextLastPart - lastPart)/2).toString().padStart(4, '0');
        domDown = orderDown = nextDomOrderParts.join('_');
      }

      let noChildren = attributes['data-no_children'] ?? false;
      if (attributes['data-no_up_down']) {
        noChildren = true;
      }

      if ((canvasBorderAllElements || canvasBorderAllAlways) && !flagExistingHTMLContent && !hasChildren && noChildren) {
        children.unshift(showAdditionalDomInfo(item.t9_pagdom_dom_id));
      }
      */
      return (
        <>
          <DragAndDropCanvasItems
            dom_id={data_id_index_new}
            dom_tag={item.type}
            dom_attributes={attributes}
            dom_children={children}
            deleteOnClick={deleteDomItems}
            editOnClick={editDomItems}
          />
        </>
      );
    });
  };

  const processAttributes = (attributes: any, tag: any, item: any, dom_id: any) => {
    attributes = {...attributes};
    // style
    if (!!attributes['style']) {
      attributes['style'] = css2json(attributes['style']);
    }
    // class
    if (!attributes['className']) {
      attributes['className'] = '';
    }
    if (attributes['class']) {
      attributes['className']+= ' ' + attributes['class'];
      delete attributes['class'];
    }
    // glowing
    if (attributes['className'].indexOf('nf_glowing_container') == -1) {
      attributes['className']+= ' ' + 'nf_glowing_container';
    }
    // border
    if ((canvasBorderAllElements || canvasBorderAllAlways) && attributes['className'].indexOf('nf_glowing_container_hover') == -1) {
      attributes['className']+= ' ' + 'nf_glowing_container_hover';
    }
    attributes['className'] = attributes['className'].trim();
    // dataset
    attributes['data-dom_id'] = dom_id;
    // on mouse over / out
    attributes['onMouseOver'] = canvasHandleMouseOver;
    attributes['onMouseOut'] = canvasHandleMouseOut;
    return attributes;
  };

  const canvasHandleMouseOver = (event) => {
    if (event.target.dataset?.dom_id) {
      setDomOneItem(event.target.dataset.dom_id);
      const elem = document.getElementById(event.target.dataset?.dom_id + '_controls');
      if (elem) {
        elem.style.display = 'block';
      }
    } else {
      const parent = event.target.closest('.nf_glowing_container');
      const { dom_id } = parent.dataset;
      if (dom_id) {
        const elem = document.getElementById(dom_id + '_controls');
        if (elem) {
          elem.style.display = 'block';
        }
      }
    }
  };

  const canvasHandleMouseOut = (event) => {
    event.target.classList.remove('nf_glowing_container_hover', 'nf_glowing_container_drag_target');
    // remove controls
    if (event.target.dataset?.dom_id) {
      const elem = document.getElementById(event.target.dataset?.dom_id + '_controls');
      if (elem) {
        elem.style.display = 'none';
      }
    } else {
      const parent = event.target.closest('.nf_glowing_container');
      const { dom_id } = parent.dataset;
      if (dom_id) {
        const elem = document.getElementById(dom_id + '_controls');
        if (elem) {
          elem.style.display = 'none';
        }
      }
    }
  };

  const renderDomOneItemToCanvas = () => {
    if (!domOneItem) {
      return;
    }
    const item = domItems.find(item => item.t9_pagdom_dom_id == domOneItem);
    return (
      <>
        <PropertiesTable width="100%">
          <tr>
            <th>{loc('NF.Form.Name', 'Name')}</th>
            <th>{loc('NF.Form.Value', 'Value')}</th>
          </tr>
          <tr>
            <td align="left">{loc('NF.Form.DomID', 'Dom #')}:</td>
            <td align="left">{item['t9_pagdom_dom_id']}</td>
          </tr>
          <tr>
            <td align="left">{loc('NF.Form.ParentID', 'Parent #')}:</td>
            <td align="left">{item['t9_pagdom_dom_parent_id']}</td>
          </tr>
          <tr>
            <td align="left">{loc('NF.Form.Order', 'Order')}:</td>
            <td align="left">{item['t9_pagdom_dom_order']}</td>
          </tr>
        </PropertiesTable>
      </>
    );
  };

  const handleChangePanelItemsDropElement = (event) => {
    let parameters = modalElementParameters ?? {};
    parameters[event.target.name] = event.target.value;
    setModalElementParameters(parameters);
  };

  const handleChangePanelItemsEditElement = (event) => {
    let parameters = modalEditParameters ?? {};
    parameters[event.target.name] = event.target.value;
    setModalEditParameters(parameters);
  };

  const handleChangePanelItemsStylesElement = (event) => {
    let parameters = modalStyleParameters ?? {};
    parameters[event.target.name] = event.target.value;
    setModalStyleParameters(parameters);
  };

  const handleSubmitPanelItemsDropEditElement = (event) => {
    const dom_index = modalEditDomId.split('__')[1].split('_');
    const item = array_key_get(domParsed, [...dom_index]);
    let parameters = modalEditParameters ?? {};
    let attributes = {};
    const temp = parameters?.nf_t9_element_attributes.split("\n");
    for (let i in temp) {
      let temp2 = temp[i].split('=', 2);
      attributes[temp2[0]] = str_trim(temp2[1], '"');
    }
    attributes['style'] = parameters?.nf_t9_element_styles ?? '';
    let domCopyParsed = [...domParsed];
    let dom_index2 = [...dom_index].map(v => /^\d+$/.test(String(v)) ? Number(v) : v);
    dom_index2.push('props');
    array_key_set(domCopyParsed, [...dom_index2], {...attributes});
    setDomParsed(domCopyParsed);
    // reset form
    setModalEditParameters({
      nf_t9_element_attributes: '',
      nf_t9_element_styles: '',
    });
    nf_t9_element_styles_ref.current.value = '';
    nf_t9_element_attributes_ref.current.value = '';
    // hide dialog
    setIsEditDialogOpen(false);
  };

  const savePageHandler = async () => {
    let result = await RequestAPIPost('/API/V1/T9/SyncHTMLEditor/_SyncHTMLRecord', {
      t9_page_id: PageData.t9_page_id,
      t9_page_css_styles: PageData.t9_page_css_styles,
      t9_page_html_content_wysiwyg: render_json_to_html(domParsed, 'body'),
      parameters: parametersItems,
    });
    if (result?.success) {
      alert(loc('NF.Form.Success', 'Success!'));
    } else if (result?.error) {
      alert(result?.error.join('\n'));
    }
  };

  const refreshPageHandler = () => {
    window.location.reload();
  };

  const previewPageHandler = () => {
    window.location.href = '/Numbers/Templates/Forms/Controller/Pages/_Preview?t9_page_id=' + PageData.t9_page_id;
  };

  const handleSubmitPanelItemsDropStyleElement = (event) => {
    let parameters = modalStyleParameters ?? {};
    PageData.t9_page_css_styles = parameters['nf_t9_page_css_styles'] ?? PageData?.t9_page_css_styles ?? '';
    setIsStyleDialogOpen(false);
  };

  const handleSubmitPanelItemsParametersElement = (event) => {
    const name = nf_t9_pagparam_name_new_ref.current.value;
    const shareable = nf_t9_pagparam_sm_sharefield_code_ref.current.value;
    const existing = parametersItems.filter(item => {return item.t9_pagparam_name == name});
    if (name && shareable && existing.length == 0) {
      let parametersItems2 = parametersItems;
      parametersItems2.push({
        t9_pagparam_name: name,
        t9_pagparam_sm_sharefield_code: shareable
      });
      setParametersItems(parametersItems2);
      nf_t9_pagparam_name_new_ref.current.value = null;
      nf_t9_pagparam_sm_sharefield_code_ref.current.value = null
      setIsParametersDialogOpen(false);
    }
  };

  const handleSubmitPanelItemsDropElementParagraph = (event) => {
    let parameters = modalElementParameters ?? {};
    let clear_elements = false;
    let update_parent = false;
    // validate attributes
    let attributes = {};
    if (parameters?.nf_t9_element_attributes) {
      const temp = parameters?.nf_t9_element_attributes.split("\n");
      for (let i in temp) {
        let temp2 = temp[i].split('=', 2);
        attributes[temp2[0]] = str_trim(temp2[1], '"');
      }
    }
    // validate styles
    if (parameters?.nf_t9_element_styles) {
      attributes['style'] = parameters?.nf_t9_element_styles;
    }
    if (modalElementType == 'var' && parameters['nf_t9_variable']) {
      let newDom = prepareNewDomId(modalElementDropId, Object.assign(modalElementDropData, {attributes: attributes}), 'div');
      newDom['t9_pagdom_dom_tag_attributes']['data-variable'] = parameters['nf_t9_variable'];
      newDom['t9_pagdom_dom_tag_attributes']['data-no_children'] = 1;
      newDom['t9_pagdom_dom_tag_attributes']['data-element_type'] = modalElementType;
      addToDomItems(newDom);
      // reset parameters and close modal window
      setModalElementParameters(null);
      setIsModalDialogOpen(false);
      clear_elements = true;
      update_parent = modalElementDropId;
    } else if (modalElementType == 'hr') {
      let newDom = prepareNewDomId(modalElementDropId, Object.assign(modalElementDropData, {attributes: attributes}), 'hr');
      newDom['t9_pagdom_dom_tag_attributes']['data-no_children'] = 1;
      newDom['t9_pagdom_dom_tag_attributes']['data-element_type'] = modalElementType;
      addToDomItems(newDom);
      // reset parameters and close modal window
      setModalElementParameters(null);
      setIsModalDialogOpen(false);
      clear_elements = true;
      update_parent = modalElementDropId;
    } else if (modalElementType == 'img' && parameters['nf_t9_file_code']) {
      let newDom = prepareNewDomId(modalElementDropId, Object.assign(modalElementDropData, {attributes: attributes}), 'div');
      newDom['t9_pagdom_dom_tag_attributes']['data-t9_file_code'] = parameters['nf_t9_file_code'];
      newDom['t9_pagdom_dom_tag_attributes']['data-no_children'] = 1;
      newDom['t9_pagdom_dom_tag_attributes']['data-element_type'] = modalElementType;
      addToDomItems(newDom);
      // reset parameters and close modal window
      setModalElementParameters(null);
      setIsModalDialogOpen(false);
      clear_elements = true;
      update_parent = modalElementDropId;
    } else if (modalElementType == 'div') {
      addToDomItems(modalElementDropId, {
        type: 'div',
        props: attributes,
        children: []
      });
      // reset parameters and close modal window
      setModalElementParameters(null);
      setIsModalDialogOpen(false);
    } else if (modalElementType == 'paragraph' && parameters['nf_t9_texts_code']) {
      let newDom = prepareNewDomId(modalElementDropId, Object.assign(modalElementDropData, {attributes: attributes}), panelItems[modalElementType]['tag']);
      newDom['t9_pagdom_dom_tag_attributes']['data-t9_texts_code'] = parameters['nf_t9_texts_code'];
      newDom['t9_pagdom_dom_tag_attributes']['data-no_children'] = 1;
      newDom['t9_pagdom_dom_tag_attributes']['data-element_type'] = modalElementType;
      addToDomItems(newDom);
      // reset parameters and close modal window
      setModalElementParameters(null);
      setIsModalDialogOpen(false);
      clear_elements = true;
      update_parent = modalElementDropId;
    } else if (modalElementType == 'paragraph' && editorData.content && editorData.content != '<p></p>') {
      let newDom = prepareNewDomId(modalElementDropId, Object.assign(modalElementDropData, {attributes: attributes}), panelItems[modalElementType]['tag']);
      newDom['t9_pagdom_dom_tag_attributes']['data-html'] = editorData.content;
      newDom['t9_pagdom_dom_tag_attributes']['data-no_children'] = 1;
      newDom['t9_pagdom_dom_tag_attributes']['data-element_type'] = modalElementType;
      addToDomItems(newDom);
      // reset parameters and close modal window
      setEditorData({
        content: '',
      });
      setModalElementParameters(null);
      setIsModalDialogOpen(false);
      clear_elements = true;
      update_parent = modalElementDropId;
    } else if (parameters['nf_t9_list_item_num']) {
      const num = parseInt(parameters['nf_t9_list_item_num']);
      let newDom = prepareNewDomId(modalElementDropId, Object.assign(modalElementDropData, {attributes: attributes}), panelItems[modalElementType]['tag']);
      newDom['t9_pagdom_dom_tag_attributes']['data-no_children'] = 1;
      newDom['t9_pagdom_dom_tag_attributes']['data-grandpa_dom_id'] = newDom.t9_pagdom_dom_id;
      newDom['t9_pagdom_dom_tag_attributes']['data-element_type'] = modalElementType;
      addToDomItems(newDom);
      updateDomItemAttributes(modalElementDropId, {
        "data-no_children": 1,
      });
      for (let i = 1; i <= num; i++) {
        const index = (1000 + i * 10).toString();
        let newDomLi = prepareNewDomId(
          newDom.t9_pagdom_dom_id, {
            order: newDom.t9_pagdom_dom_id + '_' + index,
            shift: index,
            attributes: {
              'data-no_up_down': 1,
            }
          }, 'li');
        addToDomItems(newDomLi);
      }
      setModalElementParameters(null);
      setIsModalDialogOpen(false);
      clear_elements = true;
      update_parent = modalElementDropId;
    } else if (parameters['nf_t9_table_rows'] && parameters['nf_t9_table_cols']) {
      const rows = parseInt(parameters['nf_t9_table_rows']);
      const cols = parseInt(parameters['nf_t9_table_cols']);
      let newDom = prepareNewDomId(modalElementDropId, Object.assign(modalElementDropData, {attributes: attributes}), panelItems[modalElementType]['tag']);
      newDom['t9_pagdom_dom_tag_attributes']['data-no_children'] = 1;
      newDom['t9_pagdom_dom_tag_attributes']['data-grandpa_dom_id'] = newDom.t9_pagdom_dom_id;
      newDom['t9_pagdom_dom_tag_attributes']['data-element_type'] = modalElementType;
      addToDomItems(newDom);
      for (let i = 1; i <= rows; i++) {
        const i_index = (1000 + i * 10).toString();
        let newDomRows = prepareNewDomId(newDom.t9_pagdom_dom_id, {
          order: newDom.t9_pagdom_dom_id + '_' + i_index,
          shift: i_index,
          attributes: {
            'data-no_children': 1,
          }
        }, 'tr');
        addToDomItems(newDomRows);
        for (let j = 1; j <= cols; j++) {
          const j_index = (1000 + j * 10).toString();
          let newDomCols = prepareNewDomId(newDom.t9_pagdom_dom_id + '_' + i_index, {
            order: newDom.t9_pagdom_dom_id + '_' + i_index + '_' + j_index,
            shift: j_index,
            attributes: {
              'data-no_up_down': 1,
            }
          }, 'td');
          addToDomItems(newDomCols);
        }
      }
      setModalElementParameters(null);
      setIsModalDialogOpen(false);
      clear_elements = true;
      update_parent = modalElementDropId;
    } else if (modalElementType == 'header' && parameters['nf_t9_header_type'] && editorData.content && editorData.content != '<p></p>') {
      let newDom = prepareNewDomId(modalElementDropId, Object.assign(modalElementDropData, {attributes: attributes}), parameters['nf_t9_header_type']);
      newDom['t9_pagdom_dom_tag_attributes']['data-html'] = editorData.content;
      newDom['t9_pagdom_dom_tag_attributes']['data-no_children'] = 1;
      newDom['t9_pagdom_dom_tag_attributes']['data-element_type'] = modalElementType;
      addToDomItems(newDom);
      // reset parameters and close modal window
      setModalElementParameters(null);
      setIsModalDialogOpen(false);
      clear_elements = true;
      update_parent = modalElementDropId;
    } else if (modalElementType == 'a' && parameters['nf_t9_links_code'] && editorData.content && editorData.content != '<p></p>') {
      let newDom = prepareNewDomId(modalElementDropId, Object.assign(modalElementDropData, {attributes: attributes}), panelItems[modalElementType]['tag']);
      newDom['t9_pagdom_dom_tag_attributes']['data-t9_links_code'] = parameters['nf_t9_links_code'];
      newDom['t9_pagdom_dom_tag_attributes']['data-html'] = editorData.content;
      newDom['t9_pagdom_dom_tag_attributes']['data-no_children'] = 1;
      newDom['t9_pagdom_dom_tag_attributes']['data-element_type'] = modalElementType;
      addToDomItems(newDom);
      // reset parameters and close modal window
      setModalElementParameters(null);
      setIsModalDialogOpen(false);
      clear_elements = true;
      update_parent = modalElementDropId;
    }
    // set parent
    /*
    if (update_parent) {
      updateDomItemAttributes(update_parent, {
        "data-no_children": 1,
      });
    }
    */
    // reset
    if (clear_elements) {
      if (nf_t9_texts_code_ref.current) {
        nf_t9_texts_code_ref.current.value = null;
      }
      if (nf_t9_links_code_ref.current) {
        nf_t9_links_code_ref.current.value = null;
      }
      if (nf_t9_list_item_num_ref.current) {
        nf_t9_list_item_num_ref.current.value = null;
      }
      if (nf_t9_table_rows_ref.current) {
        nf_t9_table_rows_ref.current.value = null;
      }
      if (nf_t9_table_cols_ref.current) {
        nf_t9_table_cols_ref.current.value = null;
      }
      if (nf_t9_element_attributes_ref.current) {
        nf_t9_element_attributes_ref.current.value = null;
      }
      if (nf_t9_element_styles_ref.current) {
        nf_t9_element_styles_ref.current.value = null;
      }
      if (nf_t9_header_type_ref.current) {
        nf_t9_header_type_ref.current.value = null;
      }
      if (nf_t9_file_code_ref.current) {
        nf_t9_file_code_ref.current.value = null;
      }
      if (nf_t9_variable_ref.current) {
        nf_t9_variable_ref.current.value = null;
      }
      // reset
      setEditorData({
        content: '',
      });
    }
  };

  const prepareNewDomId = (parent_dom_id, parent_dom_data, tag) => {
    let cleanParentDomId = parent_dom_id.replace(/::up::|::down::/g, '');
    let cleanDomId = '';
    let order = '';
    const isUp = parent_dom_id.indexOf('::up::') !== -1;
    const isDown = parent_dom_id.indexOf('::down::') !== -1;
    if (isUp || isDown) {
      cleanParentDomId = parent_dom_data.parent;
      cleanDomId = parent_dom_data.dom_id;
      order = parent_dom_data.order;
    } else {
      cleanDomId = cleanParentDomId + (parent_dom_data.shift ? ('_' + parent_dom_data.shift) : '_1000');
      order = parent_dom_data.order;
    }
    const attributes = parent_dom_data?.attributes ?? {};
    return {
      't9_pagdom_dom_id': cleanDomId,
      't9_pagdom_dom_parent_id': cleanParentDomId,
      't9_pagdom_dom_order': order,
      't9_pagdom_dom_tag_name': tag,
      't9_pagdom_dom_tag_attributes': attributes,
    }
  };

  const addToDomItems = (dom_id: any, props: any) => {
    let dom_index = dom_id.split('__')[1].split('_');
    const up = dom_id.split('__')[2] == 'up';
    const down = dom_id.split('__')[2] == 'down';
    console.log(dom_index, up, down);
    /*
    dom_index.push('children');
    const domCopyParsed = [...domParsed];
    // todo handle up and down
    array_key_set(domCopyParsed, [...dom_index], props, {append: true});
    setDomParsed(domCopyParsed);
    */
  };

  const updateDomItemAttributes = (dom_id, props) => {
    let dom = domItems ?? [];
    if (dom_id.indexOf('::up::') != -1 || dom_id.indexOf('::down::') != -1) {
      let parts = dom_id.replace('::up::', '').replace('::down::').split('_');
      const last = parts.pop();
      dom_id = parts.join('_');
    }
    let one = dom.find(item => item.t9_pagdom_dom_id == dom_id);
    one.t9_pagdom_dom_tag_attributes = Object.assign(one?.t9_pagdom_dom_tag_attributes ?? {}, props);
    setDomItems(dom);
  };

  return (
    <>
      <DragDropProvider
        onDragStart={({event}) => {
          setCanvasBorderAllElements(true);
        }}
        onDragMove={(event) => {
          if (event.canceled) {
            return;
          }
          //const {target, source} = event.operation;
          //console.log(target.id, source.id);
        }}
        onDragEnd={(event) => {
          if (event.canceled) {
            return;
          }
          const {target, source} = event.operation;
          if (!!target?.id && !!source?.id) {
            setModalElementType(source?.id.split('nf_dnd_draggable_')[1]);
            setModalElementDropId(target?.id);
            //setModalElementDropData(over?.data.current ?? {});
            // modal
            setIsModalDialogOpen(true);
          }
          setCanvasBorderAllElements(false);
        }}
      >
        <div className="p-0">
          <table>
            <tr>
              <td>
                <table width="100%">
                  <tr>
                    <td width="50%" align="left">
                      <h5 className="nf_h5">{loc('NF.Form.HTMLEditorColon', 'HTML Editor:')}{' '}{PageData.t9_page_name + ' ' + PageData.t9_page_code + ' #' + PageData.t9_page_id}</h5>
                    </td>
                    <td width="50%" align="right">
                      <a href={'/Numbers/Templates/Forms/Controller/Pages/_Edit?t9_page_id=' + PageData.t9_page_id}>{loc('NF.Form.Back', 'Back')}</a>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
            <tr>
              <td>
                <table width="100%">
                  <tr>
                    <td width="200" valign="top">
                      <PanelBordered ref={panelHolderRef}>
                        {' ' + loc('NF.Form.Panel', 'Panel') + ' '}
                        <PanelItemsCenter>
                          <table width="100%">
                            <tr>
                              <td>
                                <input type="radio" onClick={e => setPanelType('icons')} value="icons" checked={panelType=='icons'} style={{verticalAlign: 'middle'}} />
                                <HTML.Icon tag="i" type="material-symbols-outlined regular local_fire_department" />
                              </td>
                              <td>
                                <input type="radio" onClick={e => setPanelType('list')} value="list" checked={panelType=='list'} style={{verticalAlign: 'middle'}} />
                                <HTML.Icon tag="i" type="material-symbols-outlined regular list" />
                              </td>
                            </tr>
                          </table>
                        </PanelItemsCenter>
                        <PanelItemsLeft>
                          {panelType=='list' && (
                            <>
                              <PanelItemsTextAndIconList>
                                {Object.values(panelItems).map(item => {
                                  return (
                                    <>
                                      <li className="nf_drag_and_hover_items nf_unselectable_text">
                                        <DragAndDropPanelItems type="list" item_key={item.item_key} item={item} />
                                      </li>
                                    </>
                                  );
                                })}
                              </PanelItemsTextAndIconList>
                            </>
                          )}
                          {panelType=='icons' && (
                            <>
                              <PanelItemsIconHolder>
                                {Object.values(panelItems).map(item => {
                                  return (
                                    <>
                                      <PanelOneItemIcon className="nf_drag_and_hover_items nf_unselectable_text">
                                        <DragAndDropPanelItems type="icons" item_key={item.item_key} item={item} />
                                      </PanelOneItemIcon>
                                    </>
                                  );
                                })}
                              </PanelItemsIconHolder>
                            </>
                          )}
                        </PanelItemsLeft>
                        <PanelItemsLeft>
                          <table width="100%">
                            <tr>
                              <th width="30%">{loc('NF.Form.Styles', 'Styles') + ':'}</th>
                              <td width="70%"><a class="nf_a" href={void(0)} onClick={() => setIsStyleDialogOpen(true)}>{PageData.t9_page_css_styles ? loc('NF.Form.Yes', 'Yes'): loc('NF.Form.No', 'No')}</a></td>
                            </tr>
                            <tr>
                              <th width="30%">{loc('NF.Form.Parameters', 'Parameters') + ':'}</th>
                              <td width="70%"><a class="nf_a" href={void(0)} onClick={() => setIsParametersDialogOpen(true)}>{parametersItems.length > 0 ? loc('NF.Form.Yes', 'Yes'): loc('NF.Form.No', 'No')}</a></td>
                            </tr>
                          </table>
                        </PanelItemsLeft>
                      </PanelBordered>
                    </td>
                    <td width={canvasHolderWidth} valign="top">
                      <CanvasBordered ref={canvasHolderRef} style={{height: canvasHolderHeight + 'px', width: canvasHolderWidth + 'px'}}>
                        <CanvasTitleTable width="100%">
                          <tr>
                            <td width="45%" align="left">
                              {' ' + loc('NF.Form.Borders', 'Borders') + ': '}<input type="checkbox" onClick={event => setCanvasBorderAllAlways(event.target.checked)} style={{verticalAlign: 'middle'}} />
                              {' | '}
                              {' ' + loc('NF.Form.WidthAndHeight', 'Width & Height') + ': '}
                                <input type="text" value={canvasDimensionWidth} style={{verticalAlign: 'middle', textAlign: 'right'}} size="4" onChange={event => setCanvasDimensionWidth(parseInt(event.target.value))} />
                                {' x '}
                                <input type="text" value={canvasDimensionHeight} style={{verticalAlign: 'middle', textAlign: 'right'}} size="4" onChange={event => setCanvasDimensionHeight(parseInt(event.target.value))} />
                            </td>
                            <td width="10%" align="center">{' ' + loc('NF.Form.Canvas', 'Canvas') + ' '}</td>
                            <td width="45%" align="right">
                              <button className="nf_primary_button" onClick={() => previewPageHandler()}>
                                <HTML.Icon tag="i" type="material-symbols-outlined regular preview" />{' '}{loc('NF.Form.Preview', 'Preview')}
                              </button>
                              {' '}
                              <button className="nf_primary_button" onClick={() => refreshPageHandler()}>
                                <HTML.Icon tag="i" type="material-symbols-outlined regular refresh" />{' '}{loc('NF.Form.Refresh', 'Refresh')}
                              </button>
                              {' '}
                              <button className="nf_primary_button" onClick={() => savePageHandler()}>
                                <HTML.Icon tag="i" type="material-symbols-outlined regular save" />{' '}{loc('NF.Form.Save', 'Save')}
                              </button>
                            </td>
                          </tr>
                        </CanvasTitleTable>
                        <div id="nf_t9_page_root" className="nf_t9_page_root" ref={canvasHTMLRef} style={{height: canvasHolderHeight + 'px', width: canvasHolderWidth + 'px', overflowY: 'scroll'}}>
                          {renderDomItemsToCanvas()}
                          <style>{domCSS}</style>
                          {!!canvasBorderAllElements && (
                            <style>
                              {'.nf_glowing_container_up_and_down { display: block; height: 0.5em !important; }'}
                            </style>
                          )}
                          {!canvasBorderAllElements && (
                            <style>
                              {'.nf_glowing_container_up_and_down { display: none; }'}
                            </style>
                          )}
                          {(
                            <style>
                              {'.nf_glowing_container_controls { display: none; }'}
                            </style>
                          )}
                        </div>
                      </CanvasBordered>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      {/* modal add */}
                      <Dialog.Window open={isModalDialogOpen} onClose={() => setIsModalDialogOpen(false)}>
                        <Dialog.Title className="tw:font-bold" onClose={() => setIsModalDialogOpen(false)}>{loc('NF.Form.AddElement', 'Add Element')}{': '}{loc(panelItems[modalElementType]['loc'], panelItems[modalElementType]['name'])}</Dialog.Title>
                        <Dialog.Body>
                          <table width="100%">
                            {modalElementType == 'img' && (
                              <>
                                <tr>
                                  <th width="15%">{loc('NF.Form.FromT9Files', 'From T/9 Files')}{':'}</th>
                                  <td width="85%">
                                    <HTML.Select id="nf_t9_file_code" name="nf_t9_file_code" ref={nf_t9_file_code_ref} className="nf_form_element_select" options={FilesOptions} searchable={true} onChange={handleChangePanelItemsDropElement} value={modalElementParameters?.nf_t9_file_code} />
                                  </td>
                                </tr>
                              </>
                            )}
                            {modalElementType == 'paragraph' && (
                              <>
                                <tr>
                                  <th width="15%">{loc('NF.Form.FromT9Texts', 'From T/9 Texts')}{':'}</th>
                                  <td width="85%">
                                    <HTML.Select id="nf_t9_texts_code" name="nf_t9_texts_code" ref={nf_t9_texts_code_ref} className="nf_form_element_select" options={TextsOptions} searchable={true} onChange={handleChangePanelItemsDropElement} value={modalElementParameters?.nf_t9_texts_code} />
                                  </td>
                                </tr>
                              </>
                            )}
                            {modalElementType == 'a' && (
                              <>
                                <tr>
                                  <th width="15%">{loc('NF.Form.FromT9Links', 'From T/9 Links')}{':'}</th>
                                  <td width="85%">
                                    <HTML.Select id="nf_t9_links_code" name="nf_t9_links_code" ref={nf_t9_links_code_ref} className="nf_form_element_select" options={LinksOptions} searchable={true} onChange={handleChangePanelItemsDropElement} value={modalElementParameters?.nf_t9_links_code} />
                                  </td>
                                </tr>
                              </>
                            )}
                            {modalElementType == 'header' && (
                              <>
                                <tr>
                                  <th width="15%">{loc('NF.Form.Header', 'Header')}{':'}</th>
                                  <td width="85%">
                                    <HTML.Select id="nf_t9_header_type" name="nf_t9_header_type" ref={nf_t9_header_type_ref} className="nf_form_element_select" options={HeadersOptions} searchable={true} onChange={handleChangePanelItemsDropElement} value={modalElementParameters?.nf_t9_header_type} />
                                  </td>
                                </tr>
                              </>
                            )}
                            {modalElementType == 'paragraph' && (
                              <>
                                <tr>
                                  <td colspan="2" align="center">{'--- '}{loc('NF.Form.OR', 'Or')}{' ---'}</td>
                                </tr>
                              </>
                            )}
                            {(modalElementType == 'paragraph' || modalElementType == 'header' || modalElementType == 'a') && (
                              <>
                                <tr>
                                  <th width="15%">{loc('NF.Form.Text', 'Text')}{':'}</th>
                                  <td width="85%">
                                    <table width="100%">
                                      <tr>
                                        <td width="100%">
                                          {editableElements}
                                        </td>
                                      </tr>
                                      <tr style={{display: toolbarElementOpen ? 'block' : 'none'}}>
                                        <td width="100%">
                                          {toolbarElement}
                                        </td>
                                      </tr>
                                      <tr>
                                        <td width="100%">
                                          <a className="tw:underline" onClick={() => {setToolbarElementOpen(!toolbarElementOpen)}}>Aa</a>
                                        </td>
                                      </tr>
                                    </table>
                                  </td>
                                </tr>
                              </>
                            )}
                            {(modalElementType == 'var') && (
                              <>
                                <tr>
                                  <th width="15%">{loc('NF.Form.Variable', 'Variable')}{':'}</th>
                                  <td width="85%">
                                    <HTML.TextArea id="nf_t9_variable" name="nf_t9_variable" ref={nf_t9_variable_ref} className="nf_form_element_textarea" onChange={handleChangePanelItemsDropElement} rows={5} defaultValue={modalElementParameters?.nf_t9_variable} />
                                  </td>
                                </tr>
                              </>
                            )}
                            {(modalElementType == 'list_bulleted' || modalElementType == 'list_numbered') && (
                              <>
                                <tr>
                                  <th width="15%">{loc('NF.Form.NumberOfItems', '# of Items')}{':'}</th>
                                  <td width="85%">
                                    <HTML.Select id="nf_t9_list_item_num" name="nf_t9_list_item_num" ref={nf_t9_list_item_num_ref} className="nf_form_element_select" options={ListItemsOptions} onChange={handleChangePanelItemsDropElement} value={modalElementParameters?.nf_t9_list_item_num} />
                                  </td>
                                </tr>
                              </>
                            )}
                            {(modalElementType == 'table_view') && (
                              <>
                                <tr>
                                  <th width="15%">{loc('NF.Form.NumberOfRows', '# of Rows')}{':'}</th>
                                  <td width="85%">
                                    <HTML.Select id="nf_t9_table_rows" name="nf_t9_table_rows" ref={nf_t9_table_rows_ref} className="nf_form_element_select" options={ListItemsOptions} onChange={handleChangePanelItemsDropElement} value={modalElementParameters?.nf_t9_table_rows} />
                                  </td>
                                </tr>
                                <tr>
                                  <th width="15%">{loc('NF.Form.NumberOfCols', '# of Columns')}{':'}</th>
                                  <td width="85%">
                                    <HTML.Select id="nf_t9_table_cols" name="nf_t9_table_cols" ref={nf_t9_table_cols_ref} className="nf_form_element_select" options={ListItemsOptions} onChange={handleChangePanelItemsDropElement} value={modalElementParameters?.nf_t9_table_cols} />
                                  </td>
                                </tr>
                              </>
                            )}
                            {(
                              <>
                                <tr>
                                  <th width="15%">{loc('NF.Form.Attributes', 'Attributes')}{':'}</th>
                                  <td width="85%">
                                    <HTML.TextArea id="nf_t9_element_attributes" name="nf_t9_element_attributes" ref={nf_t9_element_attributes_ref} className="nf_form_element_textarea" onChange={handleChangePanelItemsDropElement} rows={5} defaultValue={modalElementParameters?.nf_t9_element_attributes} />
                                  </td>
                                </tr>
                                <tr>
                                  <th width="15%">{loc('NF.Form.Styles', 'Styles')}{':'}</th>
                                  <td width="85%">
                                    <HTML.TextArea id="nf_t9_element_styles" name="nf_t9_element_styles" ref={nf_t9_element_styles_ref} className="nf_form_element_textarea" onChange={handleChangePanelItemsDropElement} rows={5} defaultValue={modalElementParameters?.nf_t9_element_styles} />
                                  </td>
                                </tr>
                              </>
                            )}
                          </table>
                        </Dialog.Body>
                        <Dialog.Footer>
                          <table width="100%">
                            <tr>
                              <td align="left">
                                <button className="nf_primary_button" onClick={handleSubmitPanelItemsDropElementParagraph}>
                                  {loc('NF.Form.Save', 'Save')}
                                </button>
                              </td>
                              <td align="right">
                                <button className="nf_secondary_button" onClick={() => setIsModalDialogOpen(false)}>
                                  {loc('NF.Form.Close', 'Close')}
                                </button>
                              </td>
                            </tr>
                          </table>
                        </Dialog.Footer>
                      </Dialog.Window>
                      {/* modal edit */}
                      <Dialog.Window open={isEditDialogOpen} onClose={() => setIsEditDialogOpen(false)}>
                        <Dialog.Title className="tw:font-bold" onClose={() => setIsEditDialogOpen(false)}>{loc('NF.Form.EditElement', 'Edit Element')}{': '}{modalEditDomId}</Dialog.Title>
                        <Dialog.Body>
                          <table width="100%">
                            {(
                              <>
                                <tr>
                                  <th width="15%">{loc('NF.Form.Attributes', 'Attributes')}{':'}</th>
                                  <td width="85%">
                                    <HTML.TextArea id="nf_t9_element_attributes" name="nf_t9_element_attributes" ref={nf_t9_element_attributes_ref} className="nf_form_element_textarea" onChange={handleChangePanelItemsEditElement} rows={10} defaultValue={modalEditParameters?.nf_t9_element_attributes} />
                                  </td>
                                </tr>
                                <tr>
                                  <th width="15%">{loc('NF.Form.Styles', 'Styles')}{':'}</th>
                                  <td width="85%">
                                    <HTML.TextArea id="nf_t9_element_styles" name="nf_t9_element_styles" ref={nf_t9_element_styles_ref} className="nf_form_element_textarea" onChange={handleChangePanelItemsEditElement} rows={10} defaultValue={modalEditParameters?.nf_t9_element_styles} />
                                  </td>
                                </tr>
                              </>
                            )}
                          </table>
                        </Dialog.Body>
                        <Dialog.Footer>
                          <table width="100%">
                            <tr>
                              <td align="left">
                                <button className="nf_primary_button" onClick={handleSubmitPanelItemsDropEditElement}>
                                  {loc('NF.Form.Save', 'Save')}
                                </button>
                              </td>
                              <td align="right">
                                <button className="nf_secondary_button" onClick={() => setIsEditDialogOpen(false)}>
                                  {loc('NF.Form.Close', 'Close')}
                                </button>
                              </td>
                            </tr>
                          </table>
                        </Dialog.Footer>
                      </Dialog.Window>
                      {/* modal styles */}
                      <Dialog.Window open={isStyleDialogOpen} onClose={() => setIsStyleDialogOpen(false)}>
                        <Dialog.Title className="tw:font-bold" onClose={() => setIsStyleDialogOpen(false)}>{loc('NF.Form.Styles', 'Styles')}{': '}</Dialog.Title>
                        <Dialog.Body>
                          <table width="100%">
                            {(
                              <>
                                <tr>
                                  <th width="15%">{loc('NF.Form.Styles', 'Styles')}{':'}</th>
                                  <td width="85%">
                                    <HTML.TextArea id="nf_t9_page_css_styles" name="nf_t9_page_css_styles" className="nf_form_element_textarea" onChange={handleChangePanelItemsStylesElement} rows={15} defaultValue={PageData?.t9_page_css_styles} />
                                  </td>
                                </tr>
                              </>
                            )}
                          </table>
                        </Dialog.Body>
                        <Dialog.Footer>
                          <table width="100%">
                            <tr>
                              <td align="left">
                                <button className="nf_primary_button" onClick={handleSubmitPanelItemsDropStyleElement}>
                                  {loc('NF.Form.Save', 'Save')}
                                </button>
                              </td>
                              <td align="right">
                                <button className="nf_secondary_button" onClick={() => setIsStyleDialogOpen(false)}>
                                  {loc('NF.Form.Close', 'Close')}
                                </button>
                              </td>
                            </tr>
                          </table>
                        </Dialog.Footer>
                      </Dialog.Window>
                      {/* modal parameters */}
                      <Dialog.Window width={500} open={isParametersDialogOpen} onClose={() => setIsParametersDialogOpen(false)}>
                        <Dialog.Title className="tw:font-bold" onClose={() => setIsParametersDialogOpen(false)}>{loc('NF.Form.Parameters', 'Parameters')}{': '}</Dialog.Title>
                        <Dialog.Body>
                          <table width="100%">
                            <>
                              <tr>
                                <th width="50%">{loc('NF.Form.Name', 'Name')}</th>
                                <th width="50%">{loc('NF.Form.Field', 'Field')}</th>
                              </tr>
                            </>
                            {!!parametersItems && parametersItems.map((item, index) => {
                              return (
                                <>
                                  <tr>
                                    <td width="40%" valign="top">
                                      <HTML.Input className="nf_form_element_input" readonly={true} defaultValue={item.t9_pagparam_name} />
                                      <br/>
                                      {'{{' + item.t9_pagparam_name + '}}'}
                                    </td>
                                    <td width="50%" valign="top">
                                      <HTML.Select className="nf_form_element_select" readonly={true} options={ShareableOptions} defaultValue={item.t9_pagparam_sm_sharefield_code} />
                                    </td>
                                    <td width="10%" valign="top">
                                      {' '}
                                    </td>
                                  </tr>
                                </>
                              );
                            })}
                            {(
                              <>
                                <tr>
                                  <td width="100%" valign="top" colspan="3">
                                    {loc('NF.Form.New', 'New')}
                                  </td>
                                </tr>
                                <tr>
                                  <td width="40%" valign="top">
                                    <HTML.Input name="t9_pagparam_name" ref={nf_t9_pagparam_name_new_ref} className="nf_form_element_input" />
                                  </td>
                                  <td width="50%" valign="top">
                                    <HTML.Select name="t9_pagparam_sm_sharefield_code" ref={nf_t9_pagparam_sm_sharefield_code_ref} className="nf_form_element_select" options={ShareableOptions} />
                                  </td>
                                  <td width="10%" valign="top">
                                    <button className="nf_secondary_button" onClick={handleSubmitPanelItemsParametersElement}>
                                      {loc('NF.Form.Add', 'Add')}
                                    </button>
                                  </td>
                                </tr>
                              </>
                            )}
                          </table>
                        </Dialog.Body>
                        <Dialog.Footer>
                          <table width="100%">
                            <tr>
                              <td align="right">
                                <button className="nf_secondary_button" onClick={() => setIsParametersDialogOpen(false)}>
                                  {loc('NF.Form.Close', 'Close')}
                                </button>
                              </td>
                            </tr>
                          </table>
                        </Dialog.Footer>
                      </Dialog.Window>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>
          </table>
        </div>
      </DragDropProvider>
      <HTML.Tag tag="style" have_html={true} value={PageData?.t9_page_css_styles} />
    </>
  );
};

export default PageHTMLEditor;
