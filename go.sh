set -e
unzip -o dcit201-assignment2.zip
rm dcit201-assignment2.zip
for d in q*/; do (cd "$d" && php index.php); done

echo "--- Q2: overriding getSku() in a temporary copy ---"
tmp=$(mktemp -d)
cp -r q2-inheritance "$tmp/"
sed -i 's/    public function isExpired/    public function getSku(): string\n    {\n        return "x";\n    }\n\n    public function isExpired/' "$tmp/q2-inheritance/FoodItem.php"
(cd "$tmp/q2-inheritance" && php index.php) || true

git rm -q --cached dcit201-assignment2.zip go.sh
git add q1-encapsulation
git commit -m "Q1: add encapsulation"
git add q2-inheritance && git commit -m "Q2: add inheritance"
git add q3-polymorphism && git commit -m "Q3: add polymorphism"
git add q4-abstraction && git commit -m "Q4: add abstraction"
git add README.md && git commit -m "Add README"
git push
rm go.sh
echo "DONE"
