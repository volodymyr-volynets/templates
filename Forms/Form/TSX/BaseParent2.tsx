class BaseParent2 {

    /**
     * Separators
     */
    public SEPARATOR_VERTICAL: string = '__separator_vertical';
    public SEPARATOR_HORIZONTAL: string = '__separator_horizontal';

    /**
     * List container
     */
    public LIST_CONTAINER: string = '__list_container';
    public LIST_LINE_CONTAINER: string = '__list_line_container';

    /**
     * Kanban
     */
    public KANBAN_CONTAINER: string = '__kanban_container';

    /**
     * Panel for messages
     */
    public PANEL_MESSAGE: string = '__message_panel';

    /**
     * Panel for logo
     */
    public PANEL_LOGO: string = '__logo_panel';

    /**
     * Panel for brand name
     */
    public PANEL_BRAND: string = '__brand_panel';

    /**
     * Panel for footer
     */
    public PANEL_FOOTER: string = '__footer_panel';

    /**
     * Panel for SMS message
     */
    public SMS_SUBJECT: string = '__sms_subject';

    /**
     * Panel for SMS message
     */
    public SMS_MESSAGE: string = '__sms_message';

    /**
     * Row for buttons
     */
    public BUTTONS: string = '__submit_buttons';

    /**
     * Row for batch buttons
     */
    public TRANSACTION_BUTTONS: string = '__submit_transaction_buttons';

    /**
     * Row for buttons
     */
    public WIDE_BUTTONS: string = '__submit_wide_buttons';

    /**
     * Hidden container/row
     */
    public HIDDEN: string = '__hidden_row_or_container';

    /**
     * Submit button
     */
    public BUTTON_SUBMIT: string = '__submit_button';
    public BUTTON_SUBMIT_DATA: any  = {'order': -100, 'button_group': 'left', 'value': 'Submit', 'loc': 'NF.Form.Submit', 'method': 'button2', 'icon': 'fa-solid fa-mouse-pointer', 'accesskey': 's', 'process_submit': true};

    /**
     * Other submit button
     */
    public BUTTON_SUBMIT_OTHER: string = '__submit_button_2';
    public BUTTON_SUBMIT_OTHER_DATA: any  = {'order': -100, 'button_group': 'left', 'value': 'Submit', 'loc': 'NF.Form.Submit', 'method': 'button2', 'icon': 'fa-solid fa-mouse-pointer', 'accesskey': 's', 'process_submit': 'other'};

    /**
     * Approve button
     */
    public BUTTON_SUBMIT_APPROVE: string = '__approve_button';
    public BUTTON_SUBMIT_APPROVE_DATA: any  = {'order': -100, 'button_group': 'left', 'value': 'Approve', 'loc': 'NF.Form.Approve', 'method': 'button2', 'icon': 'fa-regular fa-handshake', 'accesskey': 's', 'process_submit': 'other'};

    /**
     * Approve button
     */
    public BUTTON_SUBMIT_DECLINE: string = '__decline_button';
    public BUTTON_SUBMIT_DECLINE_DATA: any  = {'order': -100, 'button_group': 'left', 'type': 'danger', 'value': 'Decline', 'loc': 'NF.Form.Decline', 'method': 'button2', 'icon': 'fa-solid fa-stop', 'accesskey': 'x', 'process_submit': 'other'};

    /**
     * Continue button
     */
    public BUTTON_CONTINUE: string = '__continue_button';
    public BUTTON_CONTINUE_DATA: any  = {'order': -100, 'button_group': 'left', 'value': 'Continue', 'loc': 'NF.Form.Continue', 'method': 'button2', 'icon': 'fa-regular fa-arrow-alt-circle-right', 'accesskey': 's', 'process_submit': true};

    /**
     * Stop button
     */
    public BUTTON_STOP: string = '__stop_button';
    public BUTTON_STOP_DATA: any  = {'order': -100, 'button_group': 'left', 'type': 'danger', 'value': 'Stop', 'loc': 'NF.Form.Stop', 'method': 'button2', 'icon': 'fa-solid fa-stop', 'accesskey': 'x', 'process_submit': true};

    /**
     * Submit save
     */
    public BUTTON_SUBMIT_SAVE: string = '__submit_save';
    public BUTTON_SUBMIT_SAVE_DATA: any  = {'order': 100, 'button_group': 'left', 'value': 'Save', 'loc': 'NF.Form.Save', 'method': 'button2', 'icon': 'fa-regular fa-save', 'accesskey': 's', 'process_submit': true};

    /**
     * Submit save and new
     */
    public BUTTON_SUBMIT_SAVE_AND_NEW: string = '__submit_save_and_new';
    public BUTTON_SUBMIT_SAVE_AND_NEW_DATA: any  = {'order': 200, 'button_group': 'left', 'value': 'Save & New', 'loc': 'NF.Form.SaveAndNew', 'type': 'success', 'method': 'button2', 'icon': 'fa-regular fa-save', 'process_submit': true};

    /**
     * Submit save and close
     */
    public BUTTON_SUBMIT_SAVE_AND_CLOSE: string = '__submit_save_and_close';
    public BUTTON_SUBMIT_SAVE_AND_CLOSE_DATA: any  = {'order': 300, 'button_group': 'left', 'value': 'Save & Close', 'loc': 'NF.Form.SaveAndClose', 'type': 'default', 'method': 'button2', 'icon': 'fa-regular fa-save', 'process_submit': true};

    /**
     * Delete button, actual delete will be performed in database
     */
    public BUTTON_SUBMIT_DELETE: string = '__submit_delete';
    public BUTTON_SUBMIT_DELETE_DATA: any  = {'order': 32000, 'button_group': 'right', 'value': 'Delete', 'loc': 'NF.Form.Delete', 'type': 'danger', 'method': 'button2', 'icon': 'fa-regular fa-trash-alt', 'accesskey': 'd', 'process_submit': true, 'confirm_message': Messages::CONFIRM_DELETE};
    public BUTTON_SUBMIT_OTHER_DELETE: string = '__submit_other_delete';
    public BUTTON_SUBMIT_OTHER_DELETE_DATA: any  = {'order': 32000, 'button_group': 'right', 'value': 'Delete', 'loc': 'NF.Form.Delete', 'type': 'danger', 'method': 'button2', 'icon': 'fa-regular fa-trash-alt', 'accesskey': 'd', 'process_submit': 'other', 'confirm_message': Messages::CONFIRM_DELETE};

    /**
     * Reset button
     */
    public BUTTON_SUBMIT_RESET: string = '__submit_reset';
    public BUTTON_SUBMIT_RESET_DATA: any  = {'order': 31000, 'button_group': 'right', 'value': 'Reset', 'loc': 'NF.Form.Reset', 'type': 'warning', 'input_type': 'reset', 'icon': 'fa-solid fa-ban', 'accesskey': 'q', 'method': 'button2', 'process_submit': true, 'confirm_message': Messages::CONFIRM_RESET};

    /**
     * Blank button
     */
    public BUTTON_SUBMIT_BLANK: string = '__submit_blank';
    public BUTTON_SUBMIT_BLANK_DATA: any  = {'order': 30000, 'button_group': 'right', 'value': 'Blank', 'loc': 'NF.Form.Blank', 'type': 'default', 'icon': 'fa-regular fa-file', 'method': 'button2', 'accesskey': 'n', 'process_submit': true, 'confirm_message': Messages::CONFIRM_BLANK};

    /**
     * Refresh button
     */
    public BUTTON_SUBMIT_REFRESH: string = '__submit_refresh';
    public BUTTON_SUBMIT_REFRESH_DATA: any  = {'order': -100, 'button_group': 'left', 'value': 'Refresh', 'loc': 'NF.Form.Refresh', 'method': 'button2', 'icon': 'fa-solid fa-sync', 'accesskey': 'r', 'process_submit': true};

    /**
     * Post button
     */
    public BUTTON_SUBMIT_POST: string = '__submit_post';
    public BUTTON_SUBMIT_POST_DATA: any  = {'order': 150, 'button_group': 'left', 'value': 'Post', 'loc': 'NF.Form.Post', 'type': 'warning', 'method': 'button2', 'icon': 'fa-solid fa-archive', 'accesskey': 'p', 'process_submit': true};

    /**
     * Post provisionally button
     */
    public BUTTON_SUBMIT_TEMPORARY_POST: string = '__submit_post_temporary';
    public BUTTON_SUBMIT_TEMPORARY_POST_DATA: any  = {'order': 151, 'button_group': 'left', 'value': 'Temporary Post', 'loc': 'NF.Form.TemporaryPost', 'type': 'success', 'icon': 'fa-solid fa-archive', 'method': 'button2', 'process_submit': true};

    /**
     * Ready to post button
     */
    public BUTTON_SUBMIT_READY_TO_POST: string = '__submit_ready_to_post';
    public BUTTON_SUBMIT_READY_TO_POST_DATA: any  = {'order': 150, 'button_group': 'center', 'value': 'Ready To Post', 'loc': 'NF.Form.ReadyToPost', 'type': 'info', 'icon': 'fa-solid fa-archive', 'method': 'button2', 'process_submit': true};

    /**
     * Open button
     */
    public BUTTON_SUBMIT_OPEN: string = '__submit_open';
    public BUTTON_SUBMIT_OPEN_DATA: any  = {'order': 151, 'button_group': 'center', 'value': 'Open', 'loc': 'NF.Form.Open', 'type': 'info', 'icon': 'fa-solid fa-archive', 'method': 'button2', 'process_submit': true};

    /**
     * Mark deleted button, used in transactions
     */
    public BUTTON_SUBMIT_MARK_DELETED: string = '__submit_mark_deleted';
    public BUTTON_SUBMIT_MARK_DELETED_DATA =  this.BUTTON_SUBMIT_DELETE_DATA;

    /**
     * Print button
     */
    public BUTTON_PRINT: string = '__print_button';
    public BUTTON_PRINT_DATA: any  = {'order': -100, 'button_group': 'left', 'value': 'Print', 'loc': 'NF.Form.Print', 'type': 'default', 'icon': 'fa-solid fa-print', 'method': 'button2', 'accesskey': 'p', 'process_submit': true};

    /**
     * Submit generate
     */
    public BUTTON_SUBMIT_GENERATE: string = '__submit_generate';
    public BUTTON_SUBMIT_GENERATE_DATA: any  = {'order': 100, 'button_group': 'left', 'value': 'Generate', 'loc': 'NF.Form.Generate', 'type': 'danger', 'method': 'button2', 'icon': 'fa-solid fa-sync-alt', 'accesskey': 'g', 'process_submit': true};

    /**
     * Submit button invite
     */
    public BUTTON_INVITE_SUBMIT: string = '__submit_invite_button';
    public BUTTON_INVITE_SUBMIT_DATA: any  = {'order': -100, 'button_group': 'left', 'value': 'Submit', 'loc': 'NF.Form.Submit', 'method': 'button2', 'icon': 'fa-solid fa-mouse-pointer', 'accesskey': 's', 'process_submit': 'other'};

    /**
     * Submit button (hidden)
     */
    public BUTTON_HIDDEN_SUBMIT: string = '__submit_hidden_button';
    public BUTTON_HIDDEN_SUBMIT_DATA: any  = {'order': -100, 'button_group': 'left', 'value': 'Submit', 'loc': 'NF.Form.Submit', 'method': 'button2', 'icon': 'fa-solid fa-mouse-pointer', 'accesskey': 's', 'process_submit': 'other'};

    /**
     * Standard buttons
     */
    public BUTTONS_DATA_GROUP: any  = {
        '__submit_save': this.BUTTON_SUBMIT_SAVE_DATA,
        '__submit_save_and_new': this.BUTTON_SUBMIT_SAVE_AND_NEW_DATA,
        '__submit_blank': this.BUTTON_SUBMIT_BLANK_DATA,
        '__submit_reset': this.BUTTON_SUBMIT_RESET_DATA,
        '__submit_delete': this.BUTTON_SUBMIT_DELETE_DATA,
    };

    /**
     * Standard buttons for batches
     */
    public TRANSACTION_BUTTONS_DATA_GROUP: any  = {
        '__submit_save': this.BUTTON_SUBMIT_SAVE_DATA,
        '__submit_post': this.BUTTON_SUBMIT_POST_DATA,
        '__submit_post_temporary': this.BUTTON_SUBMIT_TEMPORARY_POST_DATA,
        '__submit_ready_to_post': this.BUTTON_SUBMIT_READY_TO_POST_DATA,
        '__submit_open': this.BUTTON_SUBMIT_OPEN_DATA,
        '__submit_reset': this.BUTTON_SUBMIT_RESET_DATA,
        '__submit_mark_deleted': this.BUTTON_SUBMIT_MARK_DELETED_DATA,
    };

    /**
     * Trimmed buttons for batches
     */
    public TRIMMED_TRANSACTION_BUTTONS_DATA_GROUP: any  = {
        '__submit_save': this.BUTTON_SUBMIT_SAVE_DATA,
        '__submit_post': this.BUTTON_SUBMIT_POST_DATA,
        '__submit_ready_to_post': this.BUTTON_SUBMIT_READY_TO_POST_DATA,
        '__submit_open': this.BUTTON_SUBMIT_OPEN_DATA,
        '__submit_reset': this.BUTTON_SUBMIT_RESET_DATA,
        '__submit_mark_deleted': this.BUTTON_SUBMIT_MARK_DELETED_DATA,
    };

    /**
     * Report buttons
     */
    public REPORT_BUTTONS_DATA_GROUP: any  = {
        '__submit_button': this.BUTTON_SUBMIT_DATA,
        '__submit_blank': this.BUTTON_SUBMIT_BLANK_DATA,
        '__submit_reset': this.BUTTON_SUBMIT_RESET_DATA,
    };

    /**
     * Segment list
     */
    public SEGMENT_LIST: any  = {
        'type': 'success',
        'header': {
            'icon': {'type': 'fa-regular fa-list-alt'},
            'title': 'List:'
        }
    };

    /**
     * Segment report
     */
    public SEGMENT_REPORT: any  = {
        'type': 'default',
        'header': {
            'icon': {'type': 'fa-solid fa-table'},
            'title': 'Report:'
        }
    };

    /**
     * Segment form
     */
    public SEGMENT_FORM: any  = {
        'type': 'primary',
        'header': {
            'icon': {'type': 'fa-solid fa-pen-square'},
            'title': 'View / Edit:',
            'loc': 'NF.Form.ViewEdit'
        }
    };

    /**
     * Segment form
     */
    public SEGMENT_ACTIVATE: any  = {
        'type': 'success',
        'header': {
            'icon': {'type': 'fa-solid fa-link'},
            'title': 'Activate:'
        }
    };

    /**
     * Segment task
     */
    public SEGMENT_TASK: any  = {
        'type': 'warning',
        'header': {
            'icon': {'type': 'fa-solid fa-play'},
            'title': 'Execute Task:'
        }
    };

    /**
     * Segment import
     */
    public SEGMENT_IMPORT: any  = {
        'type': 'info',
        'header': {
            'icon': {'type': 'fa-solid fa-upload'},
            'title': 'Import:'
        }
    };

    /**
     * Segment additional information
     */
    public SEGMENT_ADDITIONAL_INFORMATION: any  = {
        'type': 'info',
        'header': {
            'icon': {'type': 'fa-brands fa-envira'},
            'title': 'Additional Information:'
        }
    };

    /**
     * Segment workflows
     */
    public SEGMENT_WORKFLOWS: any  = {
        'type': 'success',
        'header': {
            'icon': {'type': ' fab fa-hubspot'},
            'title': 'Workflows:'
        }
    };

    /**
     * Segment workflow next step
     */
    public SEGMENT_WORKFLOW_NEXT_STEP: any  = {
        'type': 'warning',
        'header': {
            'icon': {'type': ' fab fa-hubspot'},
            'title': 'Workflow Next Step:'
        }
    };

    /**
     * List buttons
     */
    public LIST_BUTTONS: string = '__list_buttons';
    public LIST_BUTTONS_DATA: any  = {
        '__format': {
            '__format': {'order': 1, 'container_order': 9223372036854775807 - 1000, 'container_class': 'numbers_form_filter_sort_container', 'label_name': 'Format', 'percent': 25, 'required': true, 'method': 'select', 'default': 'text/html', 'no_choose': true, 'options_model': '\Object\Form\Model\Content\Types', 'options_options': {'i18n': 'skip_sorting'}}
        },
        '__submit_buttons': {
            '__submit_button':  Object.assign(this.BUTTON_SUBMIT_DATA, {'onclick': '$(this.form).attr(\'no_ajax\', 1); return true;'}),
            '__submit_blank': this.BUTTON_SUBMIT_BLANK_DATA,
            '__submit_reset': this.BUTTON_SUBMIT_RESET_DATA,
        }
    };

    /**
     * Report buttons
     */
    public REPORT_BUTTONS: string = '__report_buttons';
    public REPORT_BUTTONS_DATA: any  = {
        '__format': {
            '__format': {'order': 1, 'container_order': 9223372036854775807 - 1000, 'container_class': 'numbers_form_filter_sort_container', 'label_name': 'Format', 'percent': 25, 'required': true, 'method': 'select', 'default': 'text/html', 'no_choose': true, 'options_model': '\Object\Form\Model\Report\Types', 'options_options': {'i18n': 'skip_sorting'}}
        },
        '__submit_buttons': {
            '__submit_button': Object.assign(this.BUTTON_SUBMIT_DATA, {'onclick': '$(this.form).attr(\'no_ajax\', 1); return true;'}),
            '__submit_blank': this.BUTTON_SUBMIT_BLANK_DATA,
            '__submit_reset': this.BUTTON_SUBMIT_RESET_DATA,
        }
    };

    /**
     * List sort container
     */
    public LIST_SORT_CONTAINER: any  = {
        'type': 'details',
        'details_rendering_type': 'table',
        'details_new_rows': 1,
        'details_key': '\Object\Form\Model\Dummy\Sort',
        'details_pk': ['__sort'],
        'order': 1600
    }

    /**
     * Filter sort
     */
    public LIST_FILTER_SORT: any  = {
        'value': 'Filter/Sort',
        'sort': 32000,
        'icon': 'fa-solid fa-filter',
        'onclick': 'Numbers.Form.listFilterSortToggle(this);'
    };
}

export default BaseParent2;