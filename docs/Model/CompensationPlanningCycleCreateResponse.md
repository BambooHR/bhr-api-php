# # CompensationPlanningCycleCreateResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**uuid** | **string** |  | [optional]
**cycle_name** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**cycle_effective_date** | **string** |  | [optional]
**cycle_status** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**cycle_budget** | **float** | The employee-paid deduction amount. | [optional]
**cycle_currency** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**salary_included** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**bonus_included** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**equity_included** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**cycle_currency_conversion_rates** | [**\BhrSdk\Model\CurrencyConversionRateResponse[]**](CurrencyConversionRateResponse.md) | Currency conversion rates for the new cycle. rate is null when the rate could not be fetched. | [optional]
**rates_locked** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**cycle_window_start_ymd** | **\DateTime** | The date deductions end for this enrollment (YYYY-MM-DD), or null. | [optional]
**cycle_window_end_ymd** | **\DateTime** |  | [optional]
**recommendations_due_ymd** | **\DateTime** |  | [optional]
**guidelines** | [**\BhrSdk\Model\CompensationPlanningCycleCreateResponseGuidelines**](CompensationPlanningCycleCreateResponseGuidelines.md) |  | [optional]
**approvals_due_ymd** | **\DateTime** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
