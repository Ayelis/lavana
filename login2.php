<tr><td valign=top bgcolor=#CCCCCC><center><h2>Lavana Online</h2><h3>Registration</h3></center>
<table border=0 cellpadding=0 cellspacing=0><form name=specie action="index.php" method="POST">
<tr><td>Name&nbsp;Check:</td><td><?php
  include_once('functions.php');
$name=Clean($_POST['name']);
$name=ucwords(strtolower($name));
echo "'<b><font color=red>".$name."</font></b>'<br>";
if($_POST['name']!=Clean($_POST['name']))
  echo "<font color=red>Name cannot contain numbers, spaces, or punctuation.</font>";

?>
<tr><td>Repeat&nbsp;Password:</td><td><input name=pwd2 type=password></td></tr>
<tr><td>Email:</td><td><input name=email type=text value="<?php echo $_POST['email']; ?>"> (optional)<?php
if($_POST['email'])
echo "<br><font color=red>Something was wrong with your email address. Please check.";
?></td></tr>
<tr><td>Species:</td><td><select name=species onchange="Checkval();">
<option value=1>Korat</option>
<option value=2>Sub-Athia</option>
<option value=3>Heifia</option>
<option value=4>Trahe</option>
<option value=5>Ogrepta</option>
<option value=6>Nigia</option>
<option value=7>Onago</option>
<option value=8>Swype</option>
<option value=9>Night Cat</option>
<option value=10>Erauq</option>
<option value=11>Nila</option>
<option value=12>Olashi</option>
<option value=13>Sky Cat</option>
<option value=14>Nickimiss</option>
<option value=15>Vofaye</option>
<option value=16>Ksracm</option>
<option value=17>Eshay</option>
<option value=18>Tlaemae</option>
<option value=19>Shugaray</option>
<option value=20>Ela</option>
</select></td></tr>

<?php include('javascript.php'); ?>

<tr><td valign=top>Description:</td><td>
<div id="a" style="display:block;" class="toggleWillHide">Korats are one of the most populous predators on Lavana, despite their average size. Equipped with powerful jaws, long claws, and a scythe-shaped protrusion of bone tipping their strong tails, these swift and agile beasts are skilled warriors.
</div>
<div id="b" style="display:none;" class="toggleWillHide">S'Athias are clean-limbed, muscular creatures with long, smooth faces and rows of sharp teeth. Tall and proud, they often have a sharp tip on their long tails and heavy claws on their paws and talons; they make formidable fighters.
</div>
<div id="c" style="display:none;" class="toggleWillHide">Maned Heifias are a pack-oriented, male-dominant species, heavily-built and enduring. Canine in body with a full, thick mane around their necks, they prefer strength over speed and teeth over claws.
</div>
<div id="d" style="display:none;" class="toggleWillHide">Trahes are huge, grey-furred hunters with wide muzzles and broad paws. Standing over twenty feet high, these well-built predators are a menace to both smaller and larger enemies.
</div>
<div id="e" style="display:none;" class="toggleWillHide">Ogreptas are one of the very few water-loving Lavanians. Greyed indigo in fur color, they are sleek and long-bodied with lengthy tails and streamlined faces-- and claws, teeth, and a tailblade with which to defend themselves.
</div>
<div id="f" style="display:none;" class="toggleWillHide">Nigias are, undoubtedly, some of Lavana's noblest creatures. Ebony in fur and yellow-eyed, these clawed, leonine predators have silky manes and sculpted muzzles.
</div>
<div id="g" style="display:none;" class="toggleWillHide">The infamous Onagos are both feared and revered throughout Lavana's populace as capable of great wisdom or great malice. They are hot-blooded serpents of incredible length, and their draconic heads are often adorned with horns or spines.
</div>
<div id="h" style="display:none;" class="toggleWillHide">Swypes are small, willowy, and long-legged creatures with streamlined faces and small, clawed paws. Often overlooked for their frail appearance, these silver-furred runners are capable of great exertions and ferocity when pressed.
</div>
<div id="i" style="display:none;" class="toggleWillHide">Night Cats are the eldest race of Lavanians, but also one of the most plain. Small at three feet high, they are dark-furred felines with elongated, clawed toes on their forepaws that resemble four-fingered hands.
</div>
<div id="j" style="display:none;" class="toggleWillHide">One of the oldest creatures in the world, Erauqs are high-strung, extremely aggressive winged canines. Able to control energy by storing it within the single blade-shaped horn that extends from their skull, these compact predators are volatile and dangerous.
</div>
<div id="k" style="display:none;" class="toggleWillHide">The oldest bipedal race of Lavana, these tribal humanoids have vaguely feline features, short and thick tails, and clawed digits. They often use rudimentary spears or knives, as well as their small fangs, in battle.
</div>
<div id="l" style="display:none;" class="toggleWillHide">A bipedal race that split off from the quadrupedal Sky Cats, Olashi are omnivorous, pale-furred humanoids. Feathered wings fold neatly to their backs and three long fangs protrude from their feline muzzles; they are often archers and tend to be rivals of the Nila.
</div>
<div id="m" style="display:none;" class="toggleWillHide">Sky Cats are large, winged felines with soft, hollow fur; this fur is able to take on any color the creature chooses, even complex patterns and combinations. Though fragile, since they are built to ride the winds, they have sharp claws and fangs to use in battle and the hunt.
</div>
<div id="n" style="display:none;" class="toggleWillHide">Nickimisses are tall, strange, gangly creatures whose legs have more joints than is normal for most Lavanians. Long in the tooth and possessing a blade of sharpened bone at their tailtip, these teal-skinned wanderers are eccentric but often surprisingly effective fighters.
</div>
<div id="o" style="display:none;" class="toggleWillHide">Vofayes are lean, sleek canines whose long legs and compact body make them excellent runners. With sharp claws, fangs, and a curving tailblade, these colorful nomads make swift and fierce hunters.
</div>
<div id="p" style="display:none;" class="toggleWillHide">Ksracms are thick, bulky canines with broad and wrinkled muzzles. Blunt-toothed and -clawed, they use crushing force to fight and innate endurance to outlast their enemies.
</div>
<div id="q" style="display:none;" class="toggleWillHide">Small and light, these feathered mammals are swift, sharp-taloned, and intelligent. Eshays are not terribly strong, but their agility and dexterity often make up for their lack of physical might.
</div>
<div id="r" style="display:none;" class="toggleWillHide">Brown-furred, arboreal Tlaemaes are one of the smaller beasts of Lavana, standing at just under three feet; they have clawed opposable digits at each elbow and heel to help them better maneuver in the canopy. With small teeth and claws, they do not initially seem dangerous, but they often catch overconfident enemies by surprise through virtue of their 'harmless' appearance.
</div>
<div id="s" style="display:none;" class="toggleWillHide">Cinnamon-furred felines, Shugarays are large and loose-skinned with a glossy pelt. Average in most areas, they are enduring runners who use their heavy claws and sharp teeth in battle.
</div>
<div id="t" style="display:none;" class="toggleWillHide">Golden-furred hunters of the savannahs, Elas are well-sculpted beasts with long, muscular limbs and proud muzzles. The huge, sickle-shaped claws tipping their broad paws are their weapon of choice, but their tailblade and fangs are not to be dismissed lightly.
</div>
</td></tr>
<tr><td colspan=2><input type=submit value="Register!"></td></tr>
<input name=pwd type=hidden value="<?php echo $_POST['pwd']; ?>">
<input name=name type=hidden value="<?php echo $name; ?>">
</form></table>
</td></tr></table>
