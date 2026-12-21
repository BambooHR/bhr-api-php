# # TimeOffPolicyMilestoneV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | The unique identifier for the milestone. | [optional] [readonly]
**accrual_begins_interval** | **int** | How long after the accrual-begins reference point this milestone takes effect, measured in the unit given by accrualBeginsType. | [optional]
**accrual_begins_type** | **string** | The unit used with accrualBeginsInterval to determine when this milestone begins. | [optional]
**accrual_hours** | **float** | The employee-paid deduction amount. | [optional]
**accrual_interval** | **string** | How often time is accrued for this milestone. | [optional]
**maximum_hours** | **float** | The maximum balance an employee may hold under this milestone. Null when there is no cap. | [optional]
**maximum_carry_over** | **float** | The maximum balance that may carry over at the carryover date. Null when there is no carryover cap. | [optional]
**minimum_carry_over** | **float** | The minimum balance retained at the carryover date. Null when no minimum is configured. | [optional]
**accrues_per_hour_worked** | **bool** | Whether time accrues per hour worked rather than on a fixed schedule. | [optional]
**preaccruing** | **bool** | Whether the accrual is granted at the start of the period (preaccruing) rather than at the end. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
