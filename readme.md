Electronics Theory — Likely Exam Q&A
1. BJT as Amplifier and Switch
Q1. Explain how a BJT works as an amplifier.
A BJT is biased in the active region (base-emitter junction forward biased, base-collector junction reverse biased). A small change in base current (IB) produces a proportionally larger change in collector current (IC), since IC = β·IB. This current gain lets a weak input signal at the base control a much larger output signal at the collector, so the transistor amplifies voltage/current/power.
Q2. Explain how a BJT works as a switch.
As a switch, the BJT is operated in only two regions:
Cut-off: Both junctions reverse biased, IB = 0, so IC ≈ 0. Transistor acts as an OPEN switch.
Saturation: Both junctions forward biased, IB is large enough that IC reaches its maximum (VCE ≈ 0.2 V). Transistor acts as a CLOSED switch.
The transistor is driven quickly between these two states (not operated in the linear/active region) to switch a load ON/OFF.
Q3. Differentiate BJT as amplifier vs BJT as switch.
| Aspect | Amplifier | Switch |
|---|---|---|
| Region of operation | Active region | Cut-off & Saturation |
| Input | Small continuous signal | ON/OFF (digital) signal |
| Output | Proportional amplified signal | Only two states (0 or Vcc) |
| VCE | Varies between 0 and Vcc | Either ≈ Vcc (OFF) or ≈ 0 (ON) |
2. Thyristor (SCR)
Q4. What is a thyristor? Explain its construction.
A thyristor (Silicon Controlled Rectifier, SCR) is a four-layer (P-N-P-N) semiconductor device with three terminals: Anode (A), Cathode (K), and Gate (G). It behaves like two transistors (PNP and NPN) connected back to back.
Q5. Explain the working principle of a thyristor.
In forward blocking mode, the SCR remains OFF even with forward voltage until a small gate current triggers it.
When a sufficient gate pulse is applied, the two-transistor regenerative feedback turns both transistors ON, causing the device to latch into full conduction.
Once triggered, the SCR continues conducting even if the gate signal is removed — it only turns OFF when the anode current falls below the holding current (or the supply is reversed).
It conducts only in one direction (like a controlled diode).
Q6. Draw and explain the V-I characteristics of an SCR. (mention: forward blocking region, forward conduction region, breakover voltage, holding current, reverse blocking region)
3. Triac
Q7. Explain the working principle of a Triac.
A Triac (Triode for Alternating Current) is a bidirectional thyristor equivalent to two SCRs connected in anti-parallel (inverse-parallel) with a common gate. Unlike an SCR, it can conduct current in both directions.
It has three terminals: MT1, MT2 (main terminals) and Gate.
A gate pulse can trigger conduction regardless of the polarity of the voltage across MT1–MT2, so it works in both positive and negative half cycles of AC.
This makes it ideal for AC power control applications (light dimmers, motor speed control, AC switches).
Q8. Compare SCR and Triac.
| Feature | SCR | Triac |
|---|---|---|
| Direction of conduction | Unidirectional | Bidirectional |
| Terminals | Anode, Cathode, Gate | MT1, MT2, Gate |
| Application | DC/rectified control | AC power control |
4. Zener Diode
Q9. Explain the V-I characteristics of a Zener diode.
In forward bias, it behaves like a normal diode. In reverse bias, current remains almost zero until the reverse voltage reaches the Zener breakdown voltage (Vz), after which current increases sharply while voltage across the diode stays nearly constant at Vz. This controlled breakdown (Zener/avalanche effect) is non-destructive as long as current is limited.
Q10. State applications of the Zener diode.
Voltage regulator/reference
Overvoltage protection (clipper/limiter circuits)
Waveform shaping (clipping circuits)
Meter protection
Q11. Numerical-type question: Zener diode as a voltage regulator.
Given a supply voltage, series resistor, and Zener voltage, calculate series resistor current, load current, and Zener current using Ohm's law and KCL. (Practice with values like Vs, Rs, Vz, RL from your textbook.)
5. MOSFET
Q12. Explain the basic working principle of a MOSFET.
A MOSFET (Metal Oxide Semiconductor Field Effect Transistor) is a voltage-controlled device with three terminals: Gate, Source, Drain. The gate is insulated from the channel by a thin oxide layer. Applying a voltage at the gate creates/controls a conducting channel between source and drain (by attracting or repelling charge carriers), which controls the drain current — without drawing gate current (very high input impedance).
Q13. Compare BJT and MOSFET.
| Feature | BJT | MOSFET |
|---|---|---|
| Control | Current controlled (IB) | Voltage controlled (VGS) |
| Input impedance | Low | Very high |
| Carriers | Both electrons & holes (bipolar) | One type (unipolar) |
| Speed | Slower | Faster switching |
| Noise | Higher | Lower |
6. Transistor Configurations (CE, CB, CC)
Q14. Compare CE, CB, and CC configurations and their benefits.
| Configuration | Current Gain | Voltage Gain | Input Impedance | Output Impedance | Application/Benefit |
|---|---|---|---|---|---|
| Common Emitter (CE) | High (β) | High | Medium | Medium/High | Most used for amplification (both current & voltage gain) |
| Common Base (CB) | <1 (α) | High | Low | High | High frequency applications |
| Common Collector (CC) | High (1+β) | ≈1 (<1) | High | Low | Impedance matching / buffer (emitter follower) |
Q15. Derive/relate α and β.
α = IC/IE (common base current gain, always < 1)
β = IC/IB (common emitter current gain)
Relation: β = α/(1−α) and α = β/(1+β)
Q16. What is meant by current gain and voltage gain? State their benefit.
Current gain = ratio of output current to input current — indicates how much the device amplifies current; useful for driving higher-current loads from a weak signal.
Voltage gain = ratio of output voltage to input voltage — indicates signal amplification strength; important in amplifier design for boosting weak signals (e.g., audio, sensor signals) to usable levels.
7. Transistor Biasing
Q17. What is biasing? Why is it needed?
Biasing means setting the DC operating conditions (base current, collector current, VCE) of a transistor so it operates in the desired region (usually active region for amplification) before an AC signal is applied. It ensures faithful amplification without distortion (clipping).
Q18. Explain Fixed Bias circuit.
A single resistor (RB) connects VCC to the base, setting a fixed IB = (VCC − VBE)/RB, and IC = β·IB. Simple but poor thermal stability (Q-point shifts with temperature/β variation).
Q19. Explain Load line and Q-point with the help of a graph.
The DC load line is drawn on the output (IC vs VCE) characteristics using the equation:
VCE = VCC − IC(RC + RE)
It is a straight line with two ends: IC(max) = VCC/(RC+RE) at VCE = 0, and VCE = VCC at IC = 0.
The Q-point (quiescent point) is the intersection of the load line with the appropriate base current curve — it represents the DC operating condition of the transistor when no signal is applied.
Proper Q-point placement (mid-point of the load line) ensures maximum symmetrical swing without clipping.
Q20. Numerical: Find VCE given VCC, IC, RC, RE.
Formula: VCE = VCC − IC(RC + RE)
Example (from your notes):
VCE = 22 − 0.84(10 + 1.5) = 22 − 9.66 = 12.34 V
(Practice similar problems by varying VCC, IC, RC, RE values.)
Quick Revision Checklist
[ ] BJT: amplifier vs switch operation
[ ] Thyristor construction & working, V-I curve
[ ] Triac working principle, SCR vs Triac
[ ] Zener diode V-I curve, applications, numericals
[ ] MOSFET working, BJT vs MOSFET
[ ] CE/CB/CC comparison, α–β relation
[ ] Fixed bias, load line, Q-point (graph + numerical)