# # CompensationBenchmarkJobLocationPair

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**job_details** | [**\BhrSdk\Model\CompensationBenchmarkJobLocationPairJobDetails**](CompensationBenchmarkJobLocationPairJobDetails.md) |  | [optional]
**location_details** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]
**is_remote** | **bool** | Whether milestones are enabled. true derives progress from milestones. false deletes every existing milestone and makes progress manual via percentComplete. Omit the field to leave milestones and progress unchanged. milestones and deletedMilestoneIds are applied only when this is true. | [optional]
**benchmarks** | [**\BhrSdk\Model\CompensationBenchmarkOverview[]**](CompensationBenchmarkOverview.md) | Saved benchmarks attached to this job/location. Empty when none are configured. | [optional]
**employees** | [**\BhrSdk\Model\CompensationBenchmarkJobLocationEmployee[]**](CompensationBenchmarkJobLocationEmployee.md) |  | [optional]
**internal_job_pay_band** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
