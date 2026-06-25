import BaseParent2 from './BaseParent2.tsx'

class TestForm extends BaseParent2 {

    public form_link: string = 't9_test_form';
    public module_code: string = 'T9';
    public title: string = 'T/9 Test Form';

    public options: any = {
        segment: this.SEGMENT_FORM,
        actions: {
            refresh: true,
            new: true,
        },
    };

    public containers: any = {
        top: {default_row_type: 'grid', order: 100},
    };

    public rows: any = {
        top: {
            id: {order: 100},
            name: {order: 200},
        },
    };

    public elements: any = {
        top: {
            id: {
                id: {order: 1, row_order: 100, label_name: '#', domain: 'big_id_sequence', percent: 100, navigation: true},
            },
            name: {
                name: {order: 1, row_order: 200, label_name: 'Name', domain: 'name', percent: 100, required: true, autocomplete: 'off'},
            },
        },
    };
}

export default TestForm;