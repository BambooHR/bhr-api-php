# # CompensationBenchmarkDetailEmployee

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. | [optional]
**name** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**job_title** | [**\BhrSdk\Model\CompensationBenchmarkDetailEmployeeJobTitle**](CompensationBenchmarkDetailEmployeeJobTitle.md) |  | [optional]
**location** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]
**salary** | [**\BhrSdk\Model\CompensationBenchmarkDetailEmployeeSalary**](CompensationBenchmarkDetailEmployeeSalary.md) |  | [optional]
**variance_from_pay_band** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]
**years_at_company** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. | [optional]
**range_penetration** | **float** |  | [optional]
**compa_ratio** | **float** |  | [optional]
**compa_ratio_status** | **string** |  | [optional]
**photo_url** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**country** | **string** |  | [optional]
**is_remote** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**paid_per** | **string** | Pay period label for the employee salary amount (e.g. Year, Hour). | [optional]
**currency_conversion_failed** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**annualization_failed** | **bool** | True when pay could not be annualized (e.g. PayPeriod without a pay schedule); salary is the raw amount for paidPer. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
