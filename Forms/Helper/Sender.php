<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\Templates\Forms\Helper;

class Sender
{
    /**
     * Send SMS message
     *
     * @param int $t9_smstemplate_id
     * @param int|null $collection_id
     * @param string $phone
     * @param array $options
     *      string __nf_message_plain
     *      bool __whatsapp
     * @return array|array{error: array, success: bool}
     */
    public static function sendSMSMessage(int $t9_smstemplate_id, int|null $collection_id, string $phone, array $options = []): array
    {
        $options['__whatsapp'] ??= false;
        $options['__profile'] ??= null;
        $options['__sender_phone'] ??= null;
        // render sms template
        $result = Renderer::renderSMSTemplate(
            $t9_smstemplate_id,
            $collection_id,
            [
                'in_group_id' => null, // take from sms template collection
                'render_html_preview' => false,
                '__nf_message_plain' => $options['__nf_message_plain'] ?? null,
            ]
        );
        $rendered = $result['messages'];
        // if its MMS with picture
        if (count($rendered) == 2 && !empty($rendered[0]['media']) && !empty($rendered[1]['text'])) {
            $sms_result = \SMS::send(options: [
                'to' => $phone,
                'message' => $rendered[1]['text'],
                'media' => $rendered[0]['media'],
                'whatsapp' => $options['__whatsapp'],
                'profile' => $options['__profile'],
                'sender_phone' => $options['__sender_phone'],
            ]);
            if (empty($sms_result['success'])) {
                return $sms_result;
            }
        } else {
            foreach ($rendered as $v) {
                if (!empty($v['media'])) {
                    $sms_result = \SMS::send([
                        'to' => $phone,
                        'message' => '',
                        'media' => $v['media'],
                        'whatsapp' => $options['__whatsapp'],
                        'profile' => $options['__profile'],
                        'sender_from' => $options['__sender_phone'],
                    ]);
                } elseif (!empty($v['text'])) {
                    $sms_result = \SMS::send([
                        'to' => $phone,
                        'message' => $v['text'],
                        'whatsapp' => $options['__whatsapp'],
                        'profile' => $options['__profile'],
                        'sender_from' => $options['__sender_phone'],
                    ]);
                }
                if (empty($sms_result['success'])) {
                    return $sms_result;
                }
            }
        }
        return $result;
    }

    /**
     * Send Email message
     *
     * @param int $t9_page_id
     * @param int|null $collection_id
     * @param string $email
     * @param array $options
     *      string __nf_message_plain
     * @return array|array{error: array, success: bool}
     */
    public static function sendEmailMessage(int $t9_page_id, int $collection_id, string $email, array $options = []): array
    {
        $options['__profile'] ??= null;
        $options['user_id'] ??= null;
        $options['subject'] ??= '';
        $options['important'] = !empty($options['important']) ? 1 : 0;
        $options['sender_email'] ??= '';
        $options['sender_name'] ??= '';
        // render email template
        $message_body = Renderer::renderHTMLPage($t9_page_id, $collection_id, [
            'in_group_id' => null, // take from mail template collection
            '__nf_message_plain' => $options['__nf_message_plain'] ?? null,
        ]);
        $send_options = [
            'to' => $email,
            'subject' => $options['subject'],
            'message' => $message_body,
            'important' => $options['important'],
            // other fields
            'user_id' => $options['user_id'],
            // from
            'from' => [
                'email' => $options['sender_email'],
                'name' => $options['sender_name'],
            ]
        ];
        $result = \Mail::send($send_options);
        $result['html'] = $message_body;
        return $result;
    }

    /**
     * Send WhatsApp message
     *
     * @param int $t9_wapptemplate_id
     * @param int|null $collection_id
     * @param string $phone
     * @param array $options
     *      string __nf_message_plain
     *      bool __whatsapp
     * @return array|array{error: array, success: bool}
     */
    public static function sendWhatsAppMessage(int $t9_wapptemplate_id, int|null $collection_id, string $phone, array $options = []): array
    {
        $options['__whatsapp'] ??= true;
        $options['__profile'] ??= null;
        $options['__sender_phone'] ??= $options['__sender_phone'];
        // render sms template
        $result = Renderer::renderWhatsAppTemplate(
            $t9_wapptemplate_id,
            $collection_id,
            [
                'in_group_id' => null, // take from sms template collection
                'render_html_preview' => false,
                '__nf_message_plain' => $options['__nf_message_plain'] ?? null,
            ]
        );
        $rendered = $result['messages'];
        $sms_result = \SMS::send(options: [
            'to' => $phone,
            'message' => $rendered[0]['text'],
            //'media' => $rendered[0]['media'],
            'whatsapp' => $options['__whatsapp'],
            'profile' => $options['__profile'],
            'sender_phone' => $options['__sender_phone'],
            'content_sid' => $result['content_sid'],
            'content_variables' => $result['content_variables'],
        ]);
        if (empty($sms_result['success'])) {
            return $sms_result;
        }
        return $result;
    }
}
