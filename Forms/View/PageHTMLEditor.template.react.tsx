import React, { useEffect, useRef, useState, useLayoutEffect, useMemo } from '/node_modules/react';
import StudioEditor from '@nm/@grapesjs/studio-sdk/react';
import { canvasGridMode, tableComponent, swiperComponent, accordionComponent, listPagesComponent, iconifyComponent, layoutSidebarButtons } from '@nm/@grapesjs/studio-sdk-plugins';
import '@nm/@grapesjs/studio-sdk/style';
import { InternalizationGlobal, loc } from '/src/Numbers/Internalization.jsx';
import { RequestAPIPost, RequestAPIGet, RequestAPIDelete } from '/src/Numbers/Request.ts';

const PageHTMLEditor = ({
  colBreakpoints = { xs: 12, md: 12, lg: 12, xxl: 12 },
  props,
  loaded,
}: any) => {
  const {
    sm_frontend_tag_with_attributes: Tags,
    sm_frontend_tag_global_attributes: TagGlobalAttributes,
    page_type: PageType,
    page_data: PageData,
    test_data: TestData,
    texts_options: TextsOptions,
    files_options: FilesOptions,
    links_options: LinksOptions,
    shareable_options: ShareableOptions,
    shareable_values: ShareableValues,
  } = props;

  const {
    Internalization,
    Users,
  } = loaded;

  InternalizationGlobal.Groups = Internalization.Groups;
  InternalizationGlobal.Settings = Internalization.Settings;
  const User = Users.Settings;

  const [canvasHolderHeight, setCanvasHolderHeight] = useState(250);
  const [canvasHolderWidth, setCanvasHolderWidth] = useState(750);
  const canvasHolderRef = useRef(null);
  const editorRef = useRef(null);

  var editorNextPageIDNew = 0;

  useLayoutEffect(() => {
    if (canvasHolderRef.current) {
      const { top, height } = canvasHolderRef.current.getBoundingClientRect();
      const { innerWidth: screenWidth, innerHeight: screenHeight } = window;
      setCanvasHolderHeight(screenHeight - 5);
      setCanvasHolderWidth(screenWidth - 5);
    }
  }, []);

  // on ready, saves editor
  const onReady = (editor: any) => {
    editorRef.current = editor;
    editorRef.current.DataSources.add({
      id: 'N/F Variables',
      skipFromStorage: true,
      records: ShareableValues
    });
  };

  return (
    <div ref={canvasHolderRef} style={{width: canvasHolderWidth + 'px', height: canvasHolderHeight + 'px'}}>
      <table width="100%">
        <tr>
          <td width="50%" align="left">
            <span className="nf_h5">{loc('NF.Form.HTMLEditorColon', 'HTML Editor:')}{' '}{PageData.t9_page_project_name + ' ' + PageData.t9_page_name + ' ' + PageData.t9_page_code + ' #' + PageData.t9_page_id}</span>
          </td>
          <td width="50%" align="right">
            <a href={'/Numbers/Templates/Forms/Controller/Pages/_Edit?t9_page_id=' + PageData.t9_page_id}>{loc('NF.Form.Back', 'Back')}</a>
          </td>
        </tr>
      </table>
      <StudioEditor
        options={{
          onReady,
          licenseKey: '78bd4e20db4649b980b092ce35dfb34c0d3dd1090cb24eee8eb8a8e0c1d076f2',
          layout: {
            default: {
              type: 'row',
              style: { height: '100%' },
              children: [
                { type: 'sidebarLeft' },
                { type: 'canvasSidebarTop' },
                { type: 'sidebarRight' }
              ]
            },
            responsive: {
              // Studio will switch the layout when the editor container width is below 1000px.
              1000: {
                type: 'row',
                style: { height: '100%' },
                children: [{ type: 'sidebarLeft' }, { type: 'canvas' }]
              },
              600: {
                type: 'column',
                style: { height: '100%' },
                children: [{ type: 'canvas' }, { type: 'row', children: 'Text' }]
              }
            }
          },
          theme: 'light',
          project: {
            type: PageType,
            id: PageData.t9_page_project_code,
          },
          identity: {
            id: User.id,
          },
          storage: {
            type: 'self',
            onSave: async ({ project }) => {
              const pages = editorRef.current.Pages.getAll().map((page) => {
                const component = page.getMainComponent();
                return {
                  t9_page_project_code: PageData.t9_page_project_code,
                  t9_page_project_name: PageData.t9_page_project_name,
                  t9_page_page_code: page.getId(),
                  t9_page_page_name: page.getName(),
                  t9_page_html_content_wysiwyg: editorRef.current.getHtml({ component }),
                  t9_page_css_styles: editorRef.current.getCss({ component }),
                };
              });
              let response = await RequestAPIPost('/API/V1/T9/SyncGrapesJS/_SaveProject', {
                t9_page_project_code: project.custom.id,
                t9_page_t9_pagtype_code: project.custom.projectType,
                pages: pages,
              });
              editorRef.current.loadProjectData(editorRef.current.getProjectData());
            },
            onLoad: async () => {
              let response = await RequestAPIGet('/API/V1/T9/SyncGrapesJS/_GetProject', {
                t9_page_project_code: PageData.t9_page_project_code,
              });
              if (response.success) {
                return { project: response.project };
              } else {
                throw new Error(response.error.join('<br/>'));
              }
            },
            autosaveChanges: 100,
            autosaveIntervalMs: 10000
          },
          pages: {
            add: async ({ editor, rename }) => {
              let response = await RequestAPIPost('/API/V1/TM/ModuleSequences/_CreateSequence', {
                tm_mdlseq_tenant_id: PageData.t9_page_tenant_id,
                tm_mdlseq_module_id: null,
                tm_mdlseq_module_code: 'T9',
                tm_mdlseq_group_code: 'DEFAULT',
                tm_mdlseq_type_code: 'PAG',
                extended: 1
              });
              editorNextPageIDNew = editorNextPageIDNew + 1;
              const page = editor.Pages.add({
                id: response.counter,
                name: 'New page ' + editorNextPageIDNew,
                component: `<div>New page ${editorNextPageIDNew}</div>`
              }, {
                select: true
              });
              rename(page);
            },
          },
          assets: {
            storageType: 'self',
            onUpload: async ({ files, editor }) => {
              alert('Please use T/9 Files to upload assets!');
              return;
              const body = new FormData();
              for (const file of files) {
                body.append('files', file);
              }
              const response = await fetch('ASSETS_UPLOAD_URL', { method: 'POST', body });
              const result = await response.json();
              // The expected result should be an array of assets, eg.
              // [{ src: 'ASSET_URL' }]
              return result;
              //const results = await myUploadAssetsLogic(files);
              //return results.map(({ file, url }) => ({ id: url, src: url, name: file.name, mimeType: file.type, size: file.size }));
            },
            onDelete: async ({ assets, editor }) => {
              const file_codes = assets.map(async (asset) => {
                let response = await RequestAPIDelete('/API/V1/T9/SyncGrapesJS/_DeleteFiles', {
                  t9_page_project_code: PageData.t9_page_project_code,
                  t9_file_code: asset.attributes.id,
                });
                return asset.attributes.id;
              });
            },
            onLoad: async () => {
              let response = await RequestAPIGet('/API/V1/T9/SyncGrapesJS/_GetFiles', {
                t9_page_project_code: PageData.t9_page_project_code,
              });
              return response.files.map((file, i) => ({
                id: file['id'],
                name: file['name'],
                src: file['url']
              }));
            },
          },
          dataSources: {
            blocks: true,
          },
          gjsOptions: {
            assetManager: {
              upload: false
            }
          },
          plugins: [
            ...(PageType == 'web' ? [
              canvasGridMode.init({ /* Plugin options: https://app.grapesjs.com/docs-sdk/plugins/canvas/grid-mode */ }),
              tableComponent.init({ /* Plugin options: https://app.grapesjs.com/docs-sdk/plugins/components/table */ }),
              swiperComponent.init({ /* Plugin options: https://app.grapesjs.com/docs-sdk/plugins/components/swiper */ }),
              accordionComponent.init({ /* Plugin options: https://app.grapesjs.com/docs-sdk/plugins/components/accordion */ }),
              listPagesComponent.init({ /* Plugin options: https://app.grapesjs.com/docs-sdk/plugins/components/listPages */ }),
              iconifyComponent.init({ /* Plugin options: https://app.grapesjs.com/docs-sdk/plugins/components/iconify */ }),
            ] : []),
            layoutSidebarButtons.init({ /* Plugin options: https://app.grapesjs.com/docs-sdk/plugins/layout/sidebar-buttons */ })
          ]
      }}
    />
    </div>
  );
};

export default PageHTMLEditor;
