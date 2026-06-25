import Menu from '/../../libraries/private/Numbers/Templates/ViteReact/View/Template/Menu.template.react.tsx';
import { NFTemplateLoadProps, NFTemplateLoadLoaded, NFTemplateMountComponent } from '/src/Numbers/NFTemplateLoader.tsx';

// special function in window scope
window.nfMountMenu = function(id) {
    const props = NFTemplateLoadProps({ id: id });
    const loaded = NFTemplateLoadLoaded({ id: id });
    NFTemplateMountComponent({ id: id, component: <Menu props={props} loaded={loaded} key={props.__ts} /> });
};

// we mount all roots
$('[id^="numbers_top_menu"]').each(function(index) {
    let id = $(this).attr('id');
    const props = NFTemplateLoadProps({ id: id });
    const loaded = NFTemplateLoadLoaded({ id: id });
    NFTemplateMountComponent({ id: id, component: <Menu props={props} loaded={loaded} key={props.__ts} /> });
});