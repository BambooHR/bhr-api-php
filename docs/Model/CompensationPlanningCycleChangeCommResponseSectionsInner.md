# # CompensationPlanningCycleChangeCommResponseSectionsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**section_key** | **string** | Which section of the letter this is | [optional]
**body** | **string** | The section&#39;s HTML. Empty when the section has no content. | [optional]
**sort_order** | **int** | Position in the assembled letter | [optional]
**audience** | **string** | all for sections every recipient reads, eligible for sections only recipients who received that compensation type read | [optional]
**is_active** | **bool** | False when the section describes a compensation type this cycle does not run, so no recipient will see it | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
