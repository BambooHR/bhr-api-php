# # OnboardingExperiencePublicApi

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | Onboarding experience id (same as the new hire packet instance primary key). | [optional]
**employee_id** | **int** | Employee this onboarding experience belongs to. | [optional]
**new_hire_packet_id** | **int** | Primary key of the linked new hire packet instance (NHP row). | [optional]
**nhp_template_id** | **int** | Linked NHP template id, if any. | [optional]
**nhp_configuration_id** | **int** | Linked NHP configuration id, if any. | [optional]
**status** | **string** | Derived lifecycle status for the linked new hire packet instance. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
