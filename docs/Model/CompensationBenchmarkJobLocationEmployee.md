# # CompensationBenchmarkJobLocationEmployee

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**name** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**salary** | [**\BhrSdk\Model\CompensationBenchmarkJobLocationEmployeeSalary**](CompensationBenchmarkJobLocationEmployeeSalary.md) |  | [optional]
**photo_url** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**manager_name** | **string** |  | [optional]
**manager_title** | **string** |  | [optional]
**division** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]
**department** | **object** |  | [optional]
**paid_per** | **string** | Pay period label for the employee salary amount (e.g. Year, Hour). | [optional]
**currency_conversion_failed** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**annualization_failed** | **bool** | True when pay could not be annualized (e.g. PayPeriod without a pay schedule); salary is the raw amount for paidPer. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
