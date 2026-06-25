import PageHTMLEditor from '/../../libraries/private/Numbers/Templates/Forms/View/PageHTMLEditor.template.react.tsx';
import { NFTemplateLoadProps, NFTemplateLoadLoaded, NFTemplateMountComponent } from '/src/Numbers/NFTemplateLoader.tsx';

// special function in window scope
window.nfMountPageHTMLEditor = function(id) {
    const props = NFTemplateLoadProps({ id: id });
    const loaded = NFTemplateLoadLoaded({ id: id });
    NFTemplateMountComponent({ id: id, component: <PageHTMLEditor props={props} loaded={loaded} key={props.__ts} /> });
};

// we mount all roots
$('[id^="numbers_controller_and_view"]').each(function(index) {
    let id = $(this).attr('id');
    const props = NFTemplateLoadProps({ id: id });
    const loaded = NFTemplateLoadLoaded({ id: id });
    NFTemplateMountComponent({ id: id, component: <PageHTMLEditor props={props} loaded={loaded} key={props.__ts} /> });
});