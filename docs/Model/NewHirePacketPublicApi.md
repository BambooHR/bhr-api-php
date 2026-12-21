# # NewHirePacketPublicApi

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | Primary key of the new hire packet instance. | [optional]
**employee_id** | **int** | Employee this packet belongs to. | [optional]
**contact_employee_id** | **int** | Contact employee for the packet, if any. | [optional]
**requires_personal_information** | **bool** |  | [optional]
**requires_photo** | **bool** |  | [optional]
**requires_personal_questions** | **bool** |  | [optional]
**arrive_by_time** | **string** | Expected arrival time (time portion). | [optional]
**location** | **string** | Work location label for the new hire. | [optional]
**sent_datetime** | **string** | When the packet was sent (datetime string). | [optional]
**viewed_datetime** | **string** | When the packet was first viewed (datetime string). | [optional]
**completed_datetime** | **string** | When the packet was completed (datetime string). | [optional]
**created_by_user_id** | **int** |  | [optional]
**created_datetime** | **string** | When the packet row was created (datetime string). | [optional]
**send_get_to_know_you_email** | **bool** |  | [optional]
**get_to_know_you_email_sent** | **bool** |  | [optional]
**show_payroll_state** | **bool** |  | [optional]
**show_payroll_federal** | **bool** |  | [optional]
**show_payroll_direct_deposit** | **bool** |  | [optional]
**nhp_configuration_id** | **int** | Linked new hire packet configuration id, if any. | [optional]
**nhp_template_id** | **int** |  | [optional]
**count_nhp_gtky_sent** | **int** |  | [optional]
**cancelled** | **bool** |  | [optional]
**include_photo_option** | **bool** | Whether photo collection is offered based on configuration. | [optional]
**status** | **string** | Derived lifecycle status for the instance. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
