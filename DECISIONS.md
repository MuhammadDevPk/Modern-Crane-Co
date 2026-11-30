## 1. Who is the user, and what do they need?
Modern Crane Co internal team is end user as mentioned in pdf as well. They need a tool for quickly create design based on client input

## 2. What did you assume (crane type, inputs, units, ranges), and why?
1: Crane type:
     Assume: I decided to go with single girder
     why: bcz we have to keep things simple and solve the core problem which it does.
2: Inputs:
    Assume: We assumed Capacity, Span and height.
    Why: During my learning from yt and Gemini i found that users provides span, capacity and height we can get other inputs from these and can draw design perfectly.

3: Units:
    Assume: Assumed tones and meters
    Why: Found these industry units while learning.

4: Ranges:
    Assume: min and max ranges for inputs like 1t - 15t capacity, 6m - 22m span and 3m - 12m height.
    Why: While learning found these are the ranges suitable for single girder also we kept rule no more than 10t capacity if span is over 18m to avoid girder bending from center.

## 3. Where did each formula or rule come from, and how sure are you?
Formulas, rules and estimates got decided by discussing with Gemini.
1: End Carriage Wheelbase(span / 7, min 1.5 m)
    Where rule come from: Rule comes while discussing with gemini about them.
    How sure i'm: I'm very much high confident about this that it's almost accurate.
2: Side clearance 235 mm and roof clearance 200mm
    Where rule come from: Decided to use these values from provided pdf.
    How sure i'm: I'm medium sure that this is correct bcz i understand their purpose and as per gemini they matches with minimum legals in OSHA 1910.179(i don't know what exactly is this) but it is also true that these can fluctuate for different warehouses
3: Hook to Girder distance (620mm)
    Where rule come from: Estimate Got value from the PDF and gemini said it's correct and we can use them.
    How sure i'm: low-medium as distance can varry a lot also i don't have much knowledge about it
4: Girder depth (span / 16, min 0.45)
    Where rule come from:  This estimate is provided by Gemini.
    How sure i'm: I've low confidence in it as i think i'm not sure if it gonna bear 15t weight at 18m span girder
5: Total Column height and min bay width
    Where rule come from: Gemini constructed this formula (lifting height + 620mm + girder depth + 200mm for height and Span + 2 × 235mm for width)
    How sure i'm: Medium as i found addittion formula is correct but they depend on accuracy of the estimated formula values


## 4. What did you leave out on purpose?
I left out some detail learning/understading of the this domain, and left implmenting auth, other crane types (double girder and underhung crane) on purpose since as mentioned in doc that we have to focus on solving core problem.

## 5. What three questions would you ask our engineers?
Since i'm new to this domain so i would be asking some simple questions that i want to understand.
1: I would like to know about the inputs they wants to provide to system.
2: I would ask them the ranges, the formulas and estimates.
3: I would ask them about the feed to this software and how they want the solution to be built to solve their problems so they can take more benefit of it.

## 6. What would you do with another week?
I will be learning this domain more, understanding more formulas, rule and estimates to get to know how to use them the right way. As right now i took help from gemini in these formulas and then after that i will be improving our system for single girder if need to depending on learning or will be moving with implementing auth and double girder and underhung crane.