# # CompanyBenefitSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The unique identifier of the company benefit plan. | [optional]
**name** | **string** | The name of the company benefit plan. | [optional]
**type** | **string** | The benefit category type. | [optional]
**benefit_vendor_id** | **string** | The ID of the benefit vendor associated with this plan, or null if none. | [optional]
**deduction_type_id** | **string** | The deduction type ID for this plan, or null if not applicable. | [optional]
**company_deduction_id** | **string** | The company-level deduction record ID linked to this plan, or null if not set. | [optional]
**start_date** | **\DateTime** | The date the benefit plan becomes effective (YYYY-MM-DD), or null if not set. | [optional]
**end_date** | **\DateTime** | The date the benefit plan ends (YYYY-MM-DD), or null if ongoing. | [optional]
**allows_catch_up** | **bool** | Whether the plan allows catch-up contributions (e.g., for HSA plans for employees 55+), or null if not applicable to this plan type. | [optional]
**allows_super_catch_up** | **bool** | Whether the plan allows super catch-up contributions, or null if not applicable to this plan type. | [optional]
**is_draft** | **bool** | Whether the plan is still in a draft (not yet published) state. | [optional]
**editable** | **bool** | Whether the plan can be edited. False when the plan has any active, archived, or future enrollments. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
